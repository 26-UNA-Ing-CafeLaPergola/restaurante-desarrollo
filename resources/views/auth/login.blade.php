<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión — Café-Restaurante La Pérgola</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box}body{margin:0;min-height:100vh;background:#f6f4ee;color:#1f2820;font-family:'DM Sans',sans-serif;display:grid;place-items:center;padding:28px}.auth-shell{width:min(100%,1000px);min-height:610px;display:grid;grid-template-columns:1.04fr .96fr;background:#ffffff;border-radius:22px;overflow:hidden;box-shadow:0 24px 80px rgba(36,53,35,.15)}.visual{position:relative;overflow:hidden;background:linear-gradient(155deg,#243523 2%,#3e593c 55%,#5d7d5b);color:#fcfaf5;padding:46px;display:flex;flex-direction:column;justify-content:space-between}.visual:before,.visual:after{content:'';position:absolute;border:1px solid rgba(196,162,101,.35);border-radius:50%;width:430px;height:430px;right:-210px;top:-120px}.visual:after{width:320px;height:320px;right:-155px;top:-65px;border-color:rgba(196,162,101,.2)}.brand{position:relative;z-index:1;display:flex;gap:13px;align-items:center;color:inherit;text-decoration:none}.brand-mark{width:48px;height:48px;border-radius:50%;border:1px solid #c4a265;display:grid;place-items:center;overflow:hidden;background:#243523}.brand-mark img{width:100%;height:100%;object-fit:cover;border-radius:50%}.brand-name{font:700 21px 'Playfair Display',serif;color:#ffffff}.brand-sub{display:block;font-size:9px;letter-spacing:2px;text-transform:uppercase;color:#d5e2d3;margin-top:4px}.visual-copy{position:relative;z-index:1;max-width:385px;padding-bottom:20px}.visual-copy .kicker{font-size:10px;letter-spacing:2.5px;text-transform:uppercase;color:#e8cb9b;font-weight:700}.visual-copy h1{font:700 clamp(36px,5vw,52px)/1.08 'Playfair Display',serif;margin:15px 0}.visual-copy p{font-size:14px;color:#e7efe5;line-height:1.8;margin:0}.cup{position:absolute;right:35px;bottom:20px;font-size:115px;opacity:.08;transform:rotate(-12deg)}.visual-foot{position:relative;z-index:1;font-size:11px;letter-spacing:.4px;color:#c9d7c7}.form-side{padding:55px clamp(28px,6vw,68px);display:flex;flex-direction:column;justify-content:center}.form-side h2{font:700 32px 'Playfair Display',serif;margin:0 0 7px;color:#202c1f}.intro{font-size:13px;color:#6b7668;margin:0 0 27px}.field{margin-bottom:18px}.field label{display:block;font-size:12px;font-weight:700;margin-bottom:8px;color:#293727}.field input{width:100%;padding:13px 14px;border:1px solid #dcd5c7;border-radius:9px;font:14px 'DM Sans',sans-serif;background:#fff;color:#1f2820;outline:none;transition:.2s}.field input:focus{border-color:#435e41;box-shadow:0 0 0 3px rgba(67,94,65,.18)}.field input.is-invalid{border-color:#b54e45}.error{font-size:11px;color:#a3443b;margin-top:6px}.alert{border-radius:9px;padding:12px 14px;font-size:12px;margin-bottom:17px;line-height:1.6}.alert-danger{background:#faeeec;color:#8f342b;border:1px solid #f2d2cd}.alert-warning{background:#fdf6e7;color:#7a5823;border:1px solid #fae8c3}.submit{width:100%;border:0;border-radius:9px;padding:14px;background:#435e41;color:white;font:700 13px 'DM Sans',sans-serif;cursor:pointer;transition:.2s;margin-top:4px}.submit:hover{background:#243523;transform:translateY(-1px);box-shadow:0 8px 18px rgba(36,53,35,.25)}.switch{border-top:1px solid #ece6da;margin-top:24px;padding-top:20px;text-align:center;font-size:12px;color:#707c6f}.switch a{color:#355333;font-weight:700;text-decoration:none}.switch a:hover{text-decoration:underline}.small-note{text-align:center;color:#9aa799;font-size:10px;margin-top:24px}
        @media(max-width:720px){body{padding:14px}.auth-shell{grid-template-columns:1fr;min-height:0}.visual{min-height:230px;padding:25px}.visual-copy{padding:38px 0 0}.visual-copy h1{font-size:34px;margin:8px 0}.visual-copy p{font-size:12px}.visual-foot{display:none}.cup{font-size:80px;right:20px}.form-side{padding:31px 25px 27px}.form-side h2{font-size:28px}}
    </style>
</head>
<body>
    <div class="auth-shell">
        <aside class="visual">
            <a href="{{ route('welcome') }}" class="brand"><span class="brand-mark"><img src="{{ asset('img/logo.png') }}" alt="Logo La Pérgola"></span><span><span class="brand-name">Café-Restaurante</span><span class="brand-sub">La Pérgola</span></span></a>
            <div class="visual-copy"><div class="kicker">Un rincón para disfrutar</div><h1>Sabores que invitan a quedarse.</h1><p>Entra a tu espacio y déjanos acompañar tu día con algo rico, café recién hecho y el ambiente de siempre.</p></div>
            <div class="visual-foot">Café · Cocina · Buenos momentos</div>
        </aside>
        <main class="form-side">
            <h2>Qué bueno verte.</h2><p class="intro">Inicia sesión para continuar a tu espacio.</p>
            @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
            @if (session('mensaje'))<div class="alert alert-warning">{{ session('mensaje') }}</div>@endif
            <form action="{{ route('login') }}" method="POST">@csrf
                <div class="field"><label for="correo">Correo electrónico</label><input type="email" class="@error('correo') is-invalid @enderror" id="correo" name="correo" value="{{ old('correo') }}" required autocomplete="email" placeholder="tu@correo.com">@error('correo')<div class="error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="password">Contraseña</label><input type="password" class="@error('password') is-invalid @enderror" id="password" name="password" required autocomplete="current-password" placeholder="Escribe tu contraseña">@error('password')<div class="error">{{ $message }}</div>@enderror</div>
                <button type="submit" class="submit">Entrar a mi espacio &rarr;</button>
            </form>
            <div class="switch">¿Aún no tienes cuenta? <a href="{{ route('registro.create') }}">Crear cuenta de cliente</a></div>
            <div class="small-note">&copy; {{ date('Y') }} Café-Restaurante La Pérgola</div>
        </main>
    </div>
</body>
</html>
