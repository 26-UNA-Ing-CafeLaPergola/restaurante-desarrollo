<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Crear cuenta · Café-Restaurante La Pérgola</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box}body{margin:0;min-height:100vh;background:#f6f1e8;color:#29251f;font-family:'DM Sans',sans-serif;display:grid;place-items:center;padding:26px}.auth-shell{width:min(100%,1080px);min-height:700px;display:grid;grid-template-columns:.82fr 1.18fr;background:#fffdf8;border-radius:22px;overflow:hidden;box-shadow:0 24px 80px #3c2a1d20}.visual{position:relative;overflow:hidden;background:linear-gradient(155deg,#493021 2%,#745137 55%,#a17a4c);color:#fff9ef;padding:42px;display:flex;flex-direction:column;justify-content:space-between}.visual:before,.visual:after{content:'';position:absolute;border:1px solid #eed4a250;border-radius:50%;width:430px;height:430px;right:-210px;top:-120px}.visual:after{width:320px;height:320px;right:-155px;top:-65px;border-color:#eed4a230}.brand{position:relative;z-index:1;display:flex;gap:13px;align-items:center;color:inherit;text-decoration:none}.brand-mark{width:47px;height:47px;border-radius:50%;border:1px solid #dec08e;color:#f2d9a8;display:grid;place-items:center;font-size:23px}.brand-name{font:700 20px 'Playfair Display',serif}.brand-sub{display:block;font-size:10px;letter-spacing:2px;text-transform:uppercase;color:#ddc9ad;margin-top:4px}.visual-copy{position:relative;z-index:1;padding-bottom:30px}.visual-copy h1{font:700 42px/1.1 'Playfair Display',serif;margin:0 0 15px}.visual-copy p{font-size:13px;color:#f0e3d1;line-height:1.8}.visual-foot{position:relative;z-index:1;font-size:11px;color:#d8c4aa}.form-side{padding:38px clamp(25px,5vw,60px);display:flex;flex-direction:column;justify-content:center}.form-side h2{font:700 30px 'Playfair Display',serif;margin:0 0 6px}.intro{font-size:13px;color:#82796d;margin:0 0 22px}.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:0 15px}.field{margin-bottom:13px}.field.full{grid-column:1/-1}.field label{display:block;font-size:11px;font-weight:700;margin-bottom:6px}.field input{width:100%;padding:11px 12px;border:1px solid #e1d9cd;border-radius:8px;font:13px 'DM Sans',sans-serif;background:#fff;color:#29251f;outline:none}.field input:focus{border-color:#9e784d;box-shadow:0 0 0 3px #9e784d1b}.field input.is-invalid{border-color:#bc6457}.error{font-size:10px;color:#a3483f;margin-top:5px}.hint{font-size:10px;color:#918779;margin-top:5px}.alert{border-radius:9px;padding:11px 13px;font-size:11px;margin-bottom:13px;background:#fbefec;color:#95453c}.submit{width:100%;border:0;border-radius:9px;padding:13px;background:#65442e;color:white;font:700 13px 'DM Sans',sans-serif;cursor:pointer;margin-top:3px}.submit:hover{background:#442b20}.switch{border-top:1px solid #eee7dd;margin-top:19px;padding-top:17px;text-align:center;font-size:11px;color:#81776b}.switch a{color:#704a30;font-weight:700;text-decoration:none}.switch a:hover{text-decoration:underline}
        @media(max-width:760px){body{padding:12px}.auth-shell{grid-template-columns:1fr}.visual{min-height:190px;padding:24px}.visual-copy{padding-top:30px}.visual-copy h1{font-size:30px}.visual-foot{display:none}.form-side{padding:25px 22px}.form-grid{grid-template-columns:1fr}.field.full{grid-column:auto}}
    </style>
</head>
<body>
    <div class="auth-shell">
        <aside class="visual"><a href="<?php echo e(route('welcome')); ?>" class="brand"><span class="brand-mark">✳</span><span><span class="brand-name">Café-Restaurante</span><span class="brand-sub">La Pérgola</span></span></a><div class="visual-copy"><h1>Tu mesa también te espera.</h1><p>Crea tu cuenta y forma parte de nuestros buenos momentos. Te esperamos con café recién hecho y cocina preparada con cariño.</p></div><div class="visual-foot">Café · Cocina · Buenos momentos</div></aside>
        <main class="form-side">
            <h2>Bienvenido a la mesa.</h2><p class="intro">Crea tu cuenta de cliente para comenzar.</p>
            <?php if($errors->any()): ?><div class="alert"><?php echo e($errors->first()); ?></div><?php endif; ?>
            <form action="<?php echo e(route('registro.store')); ?>" method="POST"><?php echo csrf_field(); ?>
                <div class="form-grid">
                    <div class="field full"><label for="nombre_completo">Nombre completo</label><input type="text" class="<?php $__errorArgs = ['nombre_completo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="nombre_completo" name="nombre_completo" value="<?php echo e(old('nombre_completo')); ?>" required maxlength="120" autocomplete="name" placeholder="Tu nombre"><?php $__errorArgs = ['nombre_completo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
                    <div class="field full"><label for="correo">Correo electrónico</label><input type="email" class="<?php $__errorArgs = ['correo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="correo" name="correo" value="<?php echo e(old('correo')); ?>" required autocomplete="email" placeholder="tu@correo.com"><?php $__errorArgs = ['correo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
                    <div class="field"><label for="telefono">Teléfono <span class="hint">· opcional</span></label><input type="text" class="<?php $__errorArgs = ['telefono'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="telefono" name="telefono" value="<?php echo e(old('telefono')); ?>" maxlength="20" autocomplete="tel" placeholder="8888-8888"><?php $__errorArgs = ['telefono'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
                    <div class="field"><label for="direccion">Dirección <span class="hint">· opcional</span></label><input type="text" class="<?php $__errorArgs = ['direccion'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="direccion" name="direccion" value="<?php echo e(old('direccion')); ?>" placeholder="Tu ubicación"><?php $__errorArgs = ['direccion'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
                    <div class="field"><label for="password">Contraseña</label><input type="password" class="<?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="password" name="password" required autocomplete="new-password" placeholder="Crea una contraseña"><?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><div class="hint">Mínimo 8 caracteres, una letra y un número.</div></div>
                    <div class="field"><label for="password_confirmation">Confirmar contraseña</label><input type="password" class="<?php $__errorArgs = ['password_confirmation'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="password_confirmation" name="password_confirmation" required autocomplete="new-password" placeholder="Repítela aquí"><?php $__errorArgs = ['password_confirmation'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
                </div>
                <button type="submit" class="submit">Crear mi cuenta&nbsp; →</button>
            </form>
            <div class="switch">¿Ya tienes una cuenta? <a href="<?php echo e(route('login')); ?>">Inicia sesión</a></div>
        </main>
    </div>
</body>
</html>
<?php /**PATH C:\Users\keylo\Documents\GitHub\restaurante-desarrollo\resources\views/auth/registro.blade.php ENDPATH**/ ?>