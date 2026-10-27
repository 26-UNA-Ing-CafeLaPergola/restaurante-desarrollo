<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión · Café-Restaurante La Pérgola</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box}body{margin:0;min-height:100vh;background:#f6f1e8;color:#29251f;font-family:'DM Sans',sans-serif;display:grid;place-items:center;padding:28px}.auth-shell{width:min(100%,1000px);min-height:610px;display:grid;grid-template-columns:1.04fr .96fr;background:#fffdf8;border-radius:22px;overflow:hidden;box-shadow:0 24px 80px #3c2a1d20}.visual{position:relative;overflow:hidden;background:linear-gradient(155deg,#493021 2%,#745137 55%,#a17a4c);color:#fff9ef;padding:46px;display:flex;flex-direction:column;justify-content:space-between}.visual:before,.visual:after{content:'';position:absolute;border:1px solid #eed4a250;border-radius:50%;width:430px;height:430px;right:-210px;top:-120px}.visual:after{width:320px;height:320px;right:-155px;top:-65px;border-color:#eed4a230}.brand{position:relative;z-index:1;display:flex;gap:13px;align-items:center}.brand-mark{width:47px;height:47px;border-radius:50%;border:1px solid #dec08e;color:#f2d9a8;display:grid;place-items:center;font-size:23px}.brand-name{font:700 21px 'Playfair Display',serif}.brand-sub{display:block;font-size:9px;letter-spacing:2px;text-transform:uppercase;color:#ddc9ad;margin-top:4px}.visual-copy{position:relative;z-index:1;max-width:385px;padding-bottom:20px}.visual-copy .kicker{font-size:10px;letter-spacing:2.5px;text-transform:uppercase;color:#e7c993;font-weight:700}.visual-copy h1{font:700 clamp(36px,5vw,52px)/1.08 'Playfair Display',serif;margin:15px 0}.visual-copy p{font-size:14px;color:#f0e3d1;line-height:1.8;margin:0}.cup{position:absolute;right:35px;bottom:20px;font-size:115px;opacity:.12;transform:rotate(-12deg)}.visual-foot{position:relative;z-index:1;font-size:11px;letter-spacing:.4px;color:#d8c4aa}.form-side{padding:55px clamp(28px,6vw,68px);display:flex;flex-direction:column;justify-content:center}.form-side h2{font:700 32px 'Playfair Display',serif;margin:0 0 7px}.intro{font-size:13px;color:#82796d;margin:0 0 27px}.field{margin-bottom:18px}.field label{display:block;font-size:12px;font-weight:700;margin-bottom:8px}.field input{width:100%;padding:13px 14px;border:1px solid #e1d9cd;border-radius:9px;font:14px 'DM Sans',sans-serif;background:#fff;color:#29251f;outline:none;transition:.2s}.field input:focus{border-color:#9e784d;box-shadow:0 0 0 3px #9e784d1b}.field input.is-invalid{border-color:#bc6457}.error{font-size:11px;color:#a3483f;margin-top:6px}.alert{border-radius:9px;padding:12px 14px;font-size:12px;margin-bottom:17px;line-height:1.6}.alert-danger{background:#fbefec;color:#95453c}.alert-warning{background:#fbf2df;color:#795c2e}.submit{width:100%;border:0;border-radius:9px;padding:14px;background:#65442e;color:white;font:700 13px 'DM Sans',sans-serif;cursor:pointer;transition:.2s;margin-top:4px}.submit:hover{background:#442b20;transform:translateY(-1px);box-shadow:0 8px 18px #442b2025}.switch{border-top:1px solid #eee7dd;margin-top:24px;padding-top:20px;text-align:center;font-size:12px;color:#81776b}.switch a{color:#704a30;font-weight:700;text-decoration:none}.switch a:hover{text-decoration:underline}.small-note{text-align:center;color:#a49a8d;font-size:10px;margin-top:24px}
        @media(max-width:720px){body{padding:14px}.auth-shell{grid-template-columns:1fr;min-height:0}.visual{min-height:230px;padding:25px}.visual-copy{padding:38px 0 0}.visual-copy h1{font-size:34px;margin:8px 0}.visual-copy p{font-size:12px}.visual-foot{display:none}.cup{font-size:80px;right:20px}.form-side{padding:31px 25px 27px}.form-side h2{font-size:28px}}
    </style>
</head>
<body>
    <div class="auth-shell">
        <aside class="visual">
            <a href="<?php echo e(route('welcome')); ?>" class="brand" style="color:inherit;text-decoration:none"><span class="brand-mark">✳</span><span><span class="brand-name">Café-Restaurante</span><span class="brand-sub">La Pérgola</span></span></a>
            <div class="visual-copy"><div class="kicker">Un rincón para disfrutar</div><h1>Sabores que invitan a quedarse.</h1><p>Entra a tu espacio y déjanos acompañar tu día con algo rico, café recién hecho y el ambiente de siempre.</p></div>
            <div class="visual-foot">Café · Cocina · Buenos momentos</div><div class="cup" aria-hidden="true">☕</div>
        </aside>
        <main class="form-side">
            <h2>Qué bueno verte.</h2><p class="intro">Inicia sesión para continuar a tu espacio.</p>
            <?php if($errors->any()): ?><div class="alert alert-danger"><?php echo e($errors->first()); ?></div><?php endif; ?>
            <?php if(session('mensaje')): ?><div class="alert alert-warning"><?php echo e(session('mensaje')); ?></div><?php endif; ?>
            <form action="<?php echo e(route('login')); ?>" method="POST"><?php echo csrf_field(); ?>
                <div class="field"><label for="correo">Correo electrónico</label><input type="email" class="<?php $__errorArgs = ['correo'];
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
                <div class="field"><label for="password">Contraseña</label><input type="password" class="<?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="password" name="password" required autocomplete="current-password" placeholder="Escribe tu contraseña"><?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
                <button type="submit" class="submit">Entrar a mi espacio&nbsp; →</button>
            </form>
            <div class="switch">¿Aún no tienes cuenta? <a href="<?php echo e(route('registro.create')); ?>">Crear cuenta de cliente</a></div>
            <div class="small-note">© <?php echo e(date('Y')); ?> Café-Restaurante La Pérgola</div>
        </main>
    </div>
</body>
</html>
<?php /**PATH C:\Users\keylo\Documents\GitHub\restaurante-desarrollo\resources\views/auth/login.blade.php ENDPATH**/ ?>