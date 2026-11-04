// ============================================================================
// Jenkinsfile - CI/CD del Sistema Web de Gestión Digital para Restaurante
// Jenkins instalado en Windows: todos los comandos de consola usan "bat".
// Rama de trabajo: develop  |  Rama principal: main
// ============================================================================

// Resumen que se va llenando etapa por etapa y se envía en el correo final.
def resumen = [
    version          : 'N/D',
    unitarias        : 'NO EJECUTADAS',
    unitariasDetalle : '-',
    bd               : 'NO EJECUTADA',
    migraciones      : 'N/D',
    paquete          : 'NO EJECUTADO',
    merge            : 'NO EJECUTADO',
    staging          : 'NO EJECUTADO',
    selenium         : 'NO EJECUTADAS',
    seleniumDetalle  : '-',
    autorizacion     : 'NO EVALUADA',
    produccion       : 'NO EJECUTADO'
]

// Verifica que un sitio publicado responda 200; si no, falla la etapa.
def verificarSitio(String url) {
    bat "powershell -NoProfile -Command \"if ((Invoke-WebRequest -UseBasicParsing '${url}').StatusCode -ne 200) { exit 1 }\""
}

pipeline {
    agent any

    options {
        timestamps()
        disableConcurrentBuilds()
        skipDefaultCheckout(true)
        timeout(time: 60, unit: 'MINUTES')
    }

    // Revisión periódica del repositorio (cada ~5 minutos). También se puede lanzar manualmente.
    triggers {
        pollSCM('H/5 * * * *')
    }

    parameters {
        booleanParam(name: 'APROBACION_MANUAL', defaultValue: true,
                     description: 'Pedir confirmación manual antes de publicar en producción')
    }

    environment {
        // Repositorio (organización de GitHub)
        REPO_DESARROLLO    = 'https://github.com/26-UNA-Ing-CafeLaPergola/restaurante-desarrollo.git'

        // IDs de credenciales guardadas en Jenkins (nunca contraseñas en este archivo)
        GIT_CREDENTIALS    = 'github-credentials'
        DB_TEST_CRED       = 'db-test-credentials'
        DB_STAGING_CRED    = 'db-staging-credentials'
        STAGING_ADMIN_CRED = 'staging-admin-credentials'
        FTP_STAGING_CRED   = 'ftp-staging-credentials'
        FTP_PROD_CRED      = 'ftp-prod-credentials'

        // Servidor FTP (las credenciales se inyectan desde Jenkins)
        FTP_STAGING_URL    = 'ftp://127.0.0.1'
        FTP_PROD_URL       = 'ftp://127.0.0.1'
        FTP_STAGING_DIR    = '/staging'
        FTP_PROD_DIR       = '/produccion'
        FTP_USE_SSL        = 'false'

        // Ambientes
        URL_STAGING        = 'http://127.0.0.1:8091'
        URL_PROD           = 'http://127.0.0.1:8092'
        DIR_STAGING        = 'C:/ftp/staging'
        DIR_PROD           = 'C:/ftp/produccion'

        // Selenium Server instalado en la máquina de Jenkins
        SELENIUM_URL       = 'http://127.0.0.1:4444'
        SELENIUM_JAR       = 'C:\\selenium\\selenium-server-4.51.0.jar'

        // Destinatarios del correo (separar con comas: equipo y profesor)
        NOTIFY_LIST        = 'denilson.dequech@gmail.com, keylor.garcia.corrales@est.una.ac.cr, daylan1028@gmail.com, junior.rivas.parrales@est.una.ac.cr, taysong252@gmail.com, andresbaltodano11uni@gmail.com'

        // Herramientas en el PATH del servicio de Jenkins (ajustar si están en otra ruta)
        PATH = "C:\\Program Files\\Git\\cmd;C:\\xampp-windows-x64-8.2.12-0-VS16\\xampp\\php;C:\\ProgramData\\ComposerSetup\\bin;${env.PATH}"
        COMPOSER_HOME      = 'C:\\ProgramData\\Jenkins\\composer-home'

        // La base de datos de pruebas se define en phpunit.xml y .env.testing.
        // No se exportan DB_* de forma global: si se hiciera, sobreescribirian el
        // .env propio de staging/produccion al ejecutar artisan durante el despliegue.
    }

    stages {

        // ------------------------------------------------------------------
        stage('1. Obtener código (develop)') {
            steps {
                git branch: 'develop', url: env.REPO_DESARROLLO, credentialsId: env.GIT_CREDENTIALS
                script {
                    def ultimo = bat(returnStdout: true, script: '@git log -1 --oneline').trim()
                    resumen.version = "develop @ ${ultimo}"
                }
            }
        }

        // ------------------------------------------------------------------
        stage('2. Preparar entorno y controles de calidad') {
            steps {
                bat 'if not exist reports mkdir reports'
                bat 'call composer validate --no-check-publish'
                bat 'call composer install --no-interaction --prefer-dist --no-progress'
                bat 'copy /Y .env.testing.example .env.testing'
                bat 'php artisan key:generate --env=testing --force'
            }
        }

        // ------------------------------------------------------------------
        stage('3. Pruebas unitarias (PHPUnit)') {
            steps {
                script { resumen.unitarias = 'FALLARON' }
                withCredentials([usernamePassword(credentialsId: env.DB_TEST_CRED,
                                                  usernameVariable: 'DB_USERNAME',
                                                  passwordVariable: 'DB_PASSWORD')]) {
                    bat 'php vendor\\bin\\phpunit --configuration phpunit.xml'
                }
                script { resumen.unitarias = 'APROBADAS' }
            }
            post {
                always {
                    script {
                        def r = junit(testResults: 'storage/logs/phpunit-results.xml', allowEmptyResults: true)
                        resumen.unitariasDetalle = "${r.totalCount} pruebas, ${r.failCount} fallos, ${r.skipCount} omitidas"
                    }
                }
            }
        }

        // ------------------------------------------------------------------
        stage('4. Gestión de cambios en la base de datos') {
            steps {
                script { resumen.bd = 'FALLÓ' }

                // 4a) Migraciones pendientes respecto a la versión registrada en staging (solo lectura)
                withCredentials([usernamePassword(credentialsId: env.DB_STAGING_CRED,
                                                  usernameVariable: 'DB_USERNAME',
                                                  passwordVariable: 'DB_PASSWORD')]) {
                    withEnv(['DB_DATABASE=restaurante_staging']) {
                        script {
                            bat(returnStatus: true,
                                script: 'php artisan migrate:status --no-ansi --env=testing > reports\\migraciones-staging.txt 2>&1')
                            def txt = readFile('reports/migraciones-staging.txt')
                            def pendientes = txt.readLines().findAll { it.contains('Pending') }.collect { it.trim() }
                            if (txt.contains('Migration table not found')) {
                                resumen.migraciones = 'La BD de staging aún no tiene migraciones registradas: se aplicarán todas.'
                            } else if (pendientes) {
                                resumen.migraciones = 'Migraciones pendientes respecto a staging:\n' + pendientes.join('\n')
                            } else {
                                resumen.migraciones = 'Sin migraciones pendientes respecto a staging.'
                            }
                        }
                    }
                }

                // 4b) Validar que todas las migraciones se aplican limpias en la BD de pruebas
                withCredentials([usernamePassword(credentialsId: env.DB_TEST_CRED,
                                                  usernameVariable: 'DB_USERNAME',
                                                  passwordVariable: 'DB_PASSWORD')]) {
                    bat 'php artisan migrate:fresh --force --env=testing'
                    bat 'php artisan migrate:status --no-ansi --env=testing'
                }

                script { resumen.bd = 'VALIDADA' }
            }
        }

        // ------------------------------------------------------------------
        stage('5. Empaquetar artefacto de despliegue') {
            steps {
                script { resumen.paquete = 'FALLÓ' }
                bat 'call composer install --no-dev --optimize-autoloader --no-interaction --no-progress'
                bat 'if exist build rmdir /S /Q build'
                bat '''
                    robocopy . build /E /NFL /NDL /NJH /NJS /NP /XD "%WORKSPACE%\\.git" "%WORKSPACE%\\tests" "%WORKSPACE%\\build" "%WORKSPACE%\\node_modules" "%WORKSPACE%\\reports" "%WORKSPACE%\\artefactos" "%WORKSPACE%\\pruebas" /XF .env .env.* Jenkinsfile phpunit.xml *.log phpunit-results.xml *.zip
                    if %ERRORLEVEL% LSS 8 exit /b 0
                    exit /b 1
                '''
                bat 'if not exist artefactos mkdir artefactos'
                bat 'del /Q artefactos\\*.zip 2>nul & exit /b 0'
                bat 'powershell -NoProfile -Command "Compress-Archive -Path build\\* -DestinationPath artefactos\\restaurante_build_%BUILD_NUMBER%.zip -Force"'
                archiveArtifacts artifacts: 'artefactos/*.zip', fingerprint: true
                script { resumen.paquete = 'GENERADO' }
            }
        }

        // ------------------------------------------------------------------
        stage('6. Merge controlado develop -> main') {
            steps {
                script { resumen.merge = 'FALLÓ' }
                withCredentials([usernamePassword(credentialsId: env.GIT_CREDENTIALS,
                                                  usernameVariable: 'GIT_USER',
                                                  passwordVariable: 'GIT_TOKEN')]) {
                    bat '''
                        git config user.email "jenkins@ci.local" || exit /b 1
                        git config user.name "Jenkins CI" || exit /b 1
                        git fetch https://%GIT_USER%:%GIT_TOKEN%@github.com/26-UNA-Ing-CafeLaPergola/restaurante-desarrollo.git +refs/heads/*:refs/remotes/origin/* || exit /b 1
                        git checkout -B main origin/main || exit /b 1
                        git merge --no-ff origin/develop -m "Merge automatico develop a main validado por Jenkins - build %BUILD_NUMBER%" || exit /b 1
                        git push https://%GIT_USER%:%GIT_TOKEN%@github.com/26-UNA-Ing-CafeLaPergola/restaurante-desarrollo.git main || exit /b 1
                    '''
                }
                script { resumen.merge = 'COMPLETADO' }
            }
        }

        // ------------------------------------------------------------------
        stage('7. Despliegue en staging (FTP)') {
            steps {
                script { resumen.staging = 'FALLÓ' }
                withCredentials([usernamePassword(credentialsId: env.FTP_STAGING_CRED,
                                                  usernameVariable: 'FTP_USER',
                                                  passwordVariable: 'FTP_PASSWORD')]) {
                    bat "powershell -NoProfile -ExecutionPolicy Bypass -File scripts\\desplegar-ftp.ps1 -LocalPath \"%WORKSPACE%\\build\" -FtpUrl \"${env.FTP_STAGING_URL}\" -RemoteDirectory \"${env.FTP_STAGING_DIR}\" -UseSsl ${env.FTP_USE_SSL}"
                }
                // Migraciones en la BD de staging (usa el .env propio del ambiente, que nunca se sube)
                dir(env.DIR_STAGING) {
                    bat 'php artisan migrate --force'
                    // Crea o actualiza el administrador inicial (el seeder usa updateOrCreate, es repetible).
                    bat 'php artisan db:seed --class=AdminUsuarioSeeder --force'
                }
                verificarSitio("${env.URL_STAGING}/login")
                script { resumen.staging = 'DESPLEGADO' }
            }
        }

        // ------------------------------------------------------------------
        stage('8. Pruebas funcionales (Selenium)') {
            steps {
                script { resumen.selenium = 'FALLARON' }
                dir('pruebas') {
                    withCredentials([usernamePassword(credentialsId: env.STAGING_ADMIN_CRED,
                                                      usernameVariable: 'ADMIN_CORREO',
                                                      passwordVariable: 'ADMIN_PASSWORD')]) {
                        withEnv([
                            "BASE_URL=${env.URL_STAGING}",
                            "SELENIUM_URL=${env.SELENIUM_URL}",
                            "SELENIUM_JAR=${env.SELENIUM_JAR}"
                        ]) {
                            bat 'call ejecutar-pruebas.bat'
                        }
                    }
                }
                script { resumen.selenium = 'APROBADAS' }
            }
            post {
                always {
                    script {
                        def r = junit(testResults: 'pruebas/reports/phpunit-selenium-results.xml', allowEmptyResults: true)
                        resumen.seleniumDetalle = "${r.totalCount} pruebas, ${r.failCount} fallos, ${r.skipCount} omitidas"
                    }
                    archiveArtifacts artifacts: 'pruebas/reports/screenshots/**', allowEmptyArchive: true
                }
            }
        }

                // ------------------------------------------------------------------
        stage('9. Evaluación de resultados y autorización') {
            steps {
                script {
                    def fallas = []

                    // Validar todas las etapas anteriores
                    if (resumen.unitarias != 'APROBADAS') {
                        fallas << 'pruebas unitarias'
                    }

                    if (resumen.bd != 'VALIDADA') {
                        fallas << 'validación de base de datos'
                    }

                    if (resumen.paquete != 'GENERADO') {
                        fallas << 'empaquetado'
                    }

                    if (resumen.merge != 'COMPLETADO') {
                        fallas << 'merge a main'
                    }

                    if (resumen.staging != 'DESPLEGADO') {
                        fallas << 'despliegue en staging'
                    }

                    if (resumen.selenium != 'APROBADAS') {
                        fallas << 'pruebas funcionales'
                    }

                    // Si existe alguna falla, detener el pipeline
                    if (fallas) {
                        resumen.autorizacion = 'DENEGADA'

                        error(
                            "No se autoriza la publicación en producción. " +
                            "Etapas no aprobadas: ${fallas.join(', ')}"
                        )
                    }

                    // Solicitar autorización manual durante 5 minutos
                    if (params.APROBACION_MANUAL) {

                        try {
                            timeout(time: 5, unit: 'MINUTES') {

                                input(
                                    message: '¿Autorizar la publicación en producción?',
                                    ok: 'Autorizar'
                                )
                            }

                            resumen.autorizacion = 'Manual (aprobada)'

                            echo 'Publicación autorizada manualmente.'

                        } catch (org.jenkinsci.plugins.workflow.steps.FlowInterruptedException e) {

                            // Comprobar si la interrupción fue por timeout
                            def fueTimeout = e.causes?.any {
                                it.class.name.contains('ExceededTimeout')
                            }

                            if (fueTimeout) {

                                resumen.autorizacion =
                                    'Automática (tiempo de espera agotado)'

                                echo 'Se agotaron los 5 minutos. Autorizando automáticamente la publicación.'

                            } else {

                                // Si alguien cancela manualmente, detener
                                throw e
                            }
                        }

                    } else {

                        resumen.autorizacion =
                            'Automática (todas las etapas aprobadas)'

                        echo 'Publicación autorizada automáticamente.'
                    }
                }
            }
        }

        // ------------------------------------------------------------------
        stage('10. Despliegue en producción (FTP)') {
            steps {
                script { resumen.produccion = 'FALLÓ' }
                // Mismo artefacto (carpeta build) que ya fue validado en staging
                withCredentials([usernamePassword(credentialsId: env.FTP_PROD_CRED,
                                                  usernameVariable: 'FTP_USER',
                                                  passwordVariable: 'FTP_PASSWORD')]) {
                    bat "powershell -NoProfile -ExecutionPolicy Bypass -File scripts\\desplegar-ftp.ps1 -LocalPath \"%WORKSPACE%\\build\" -FtpUrl \"${env.FTP_PROD_URL}\" -RemoteDirectory \"${env.FTP_PROD_DIR}\" -UseSsl ${env.FTP_USE_SSL}"
                }
                dir(env.DIR_PROD) {
                    bat 'php artisan migrate --force'
                    bat 'php artisan db:seed --class=AdminUsuarioSeeder --force'
                }
                verificarSitio("${env.URL_PROD}/login")
                script { resumen.produccion = 'PUBLICADO' }
            }
        }
    }

    // ----------------------------------------------------------------------
    post {
        always {
            script {
                def estado = currentBuild.currentResult
                def color  = (estado == 'SUCCESS') ? '#2e7d32' : '#c62828'

                def cuerpo = """
                <h2 style="color:${color}">Pipeline Restaurante - ${estado}</h2>
                <table border="1" cellpadding="6" cellspacing="0" style="border-collapse:collapse">
                  <tr><td><b>Ejecución</b></td><td>#${env.BUILD_NUMBER}</td></tr>
                  <tr><td><b>Versión procesada</b></td><td>${resumen.version}</td></tr>
                  <tr><td><b>Pruebas unitarias (PHPUnit)</b></td><td>${resumen.unitarias} - ${resumen.unitariasDetalle}</td></tr>
                  <tr><td><b>Validación de base de datos</b></td><td>${resumen.bd}</td></tr>
                  <tr><td><b>Artefacto</b></td><td>${resumen.paquete}</td></tr>
                  <tr><td><b>Merge develop a main</b></td><td>${resumen.merge}</td></tr>
                  <tr><td><b>Despliegue en staging</b></td><td>${resumen.staging}</td></tr>
                  <tr><td><b>Pruebas funcionales (Selenium)</b></td><td>${resumen.selenium} - ${resumen.seleniumDetalle}</td></tr>
                  <tr><td><b>Autorización a producción</b></td><td>${resumen.autorizacion}</td></tr>
                  <tr><td><b>Despliegue en producción</b></td><td>${resumen.produccion}</td></tr>
                </table>
                <h3>Cambios de base de datos</h3>
                <pre>${resumen.migraciones}</pre>
                <p><a href="${env.BUILD_URL}">Ver la ejecución completa en Jenkins</a></p>
                """.toString()

                if (estado != 'SUCCESS') {
                    cuerpo += '<h3>Errores identificados (últimas líneas del registro)</h3><pre>${BUILD_LOG, maxLines=60, escapeHtml=true}</pre>'
                }

                emailext(
                    to: env.NOTIFY_LIST,
                    subject: "[CI/CD Restaurante] Ejecución #${env.BUILD_NUMBER} - ${estado}",
                    mimeType: 'text/html',
                    body: cuerpo,
                    attachLog: (estado != 'SUCCESS'),
                    compressLog: true
                )
            }
        }
    }
}
