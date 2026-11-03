@echo off
setlocal

if "%BASE_URL%"=="" set BASE_URL=http://127.0.0.1:8091
if "%SELENIUM_URL%"=="" set SELENIUM_URL=http://127.0.0.1:4444

if not exist reports mkdir reports
if not exist reports\screenshots mkdir reports\screenshots

call composer install --no-interaction --prefer-dist --no-progress
if errorlevel 1 exit /b 1

powershell -NoProfile -ExecutionPolicy Bypass -File "%~dp0scripts\ejecutar-selenium.ps1" -BaseUrl "%BASE_URL%" -SeleniumUrl "%SELENIUM_URL%"
exit /b %ERRORLEVEL%
