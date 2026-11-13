<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Crear cuenta — Café-Restaurante La Pérgola</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box}body{margin:0;min-height:100vh;background:#f6f4ee;color:#1f2820;font-family:'DM Sans',sans-serif;display:grid;place-items:center;padding:26px}.auth-shell{width:min(100%,1080px);min-height:700px;display:grid;grid-template-columns:.82fr 1.18fr;background:#ffffff;border-radius:22px;overflow:hidden;box-shadow:0 24px 80px rgba(36,53,35,.15)}.visual{position:relative;overflow:hidden;background:linear-gradient(155deg,#243523 2%,#3e593c 55%,#5d7d5b);color:#fcfaf5;padding:42px;display:flex;flex-direction:column;justify-content:space-between}.visual:before,.visual:after{content:'';position:absolute;border:1px solid rgba(196,162,101,.35);border-radius:50%;width:430px;height:430px;right:-210px;top:-120px}.visual:after{width:320px;height:320px;right:-155px;top:-65px;border-color:rgba(196,162,101,.2)}.brand{position:relative;z-index:1;display:flex;gap:13px;align-items:center;color:inherit;text-decoration:none}.brand-mark{width:48px;height:48px;border-radius:50%;border:1px solid #c4a265;display:grid;place-items:center;overflow:hidden;background:#243523}.brand-mark img{width:100%;height:100%;object-fit:cover;border-radius:50%}.brand-name{font:700 20px 'Playfair Display',serif;color:#ffffff}.brand-sub{display:block;font-size:10px;letter-spacing:2px;text-transform:uppercase;color:#d5e2d3;margin-top:4px}.visual-copy{position:relative;z-index:1;padding-bottom:30px}.visual-copy h1{font:700 42px/1.1 'Playfair Display',serif;margin:0 0 15px}.visual-copy p{font-size:13px;color:#e7efe5;line-height:1.8}.visual-foot{position:relative;z-index:1;font-size:11px;color:#c9d7c7}.form-side{padding:38px clamp(25px,5vw,60px);display:flex;flex-direction:column;justify-content:center}.form-side h2{font:700 30px 'Playfair Display',serif;margin:0 0 6px;color:#202c1f}.intro{font-size:13px;color:#6b7668;margin:0 0 22px}.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:0 15px}.field{margin-bottom:13px}.field.full{grid-column:1/-1}.field label{display:block;font-size:11px;font-weight:700;margin-bottom:6px;color:#293727}.field input{width:100%;padding:11px 12px;border:1px solid #dcd5c7;border-radius:8px;font:13px 'DM Sans',sans-serif;background:#fff;color:#1f2820;outline:none;transition:.2s}.field input:focus{border-color:#435e41;box-shadow:0 0 0 3px rgba(67,94,65,.18)}.field input.is-invalid{border-color:#b54e45}.error{font-size:10px;color:#a3443b;margin-top:5px}.hint{font-size:10px;color:#859083;margin-top:5px}.alert{border-radius:9px;padding:11px 13px;font-size:11px;margin-bottom:13px;background:#faeeec;color:#8f342b;border:1px solid #f2d2cd}.submit{width:100%;border:0;border-radius:9px;padding:13px;background:#435e41;color:white;font:700 13px 'DM Sans',sans-serif;cursor:pointer;margin-top:3px;transition:.2s}.submit:hover{background:#243523}.switch{border-top:1px solid #ece6da;margin-top:19px;padding-top:17px;text-align:center;font-size:11px;color:#707c6f}.switch a{color:#355333;font-weight:700;text-decoration:none}.switch a:hover{text-decoration:underline}
        @media(max-width:760px){body{padding:12px}.auth-shell{grid-template-columns:1fr}.visual{min-height:190px;padding:24px}.visual-copy{padding-top:30px}.visual-copy h1{font-size:30px}.visual-foot{display:none}.form-side{padding:25px 22px}.form-grid{grid-template-columns:1fr}.field.full{grid-column:auto}}
    </style>
</head>
<body>
    <div class="auth-shell">
        <aside class="visual"><a href="{{ route('welcome') }}" class="brand"><span class="brand-mark"><img src="{{ asset('img/logo.png') }}" alt="Logo La Pérgola"></span><span><span class="brand-name">Café-Restaurante</span><span class="brand-sub">La Pérgola</span></span></a><div class="visual-copy"><h1>Tu mesa también te espera.</h1><p>Crea tu cuenta y forma parte de nuestros buenos momentos. Te esperamos con café recién hecho y cocina preparada con cariño.</p></div><div class="visual-foot">Café · Cocina · Buenos momentos</div></aside>
        <main class="form-side">
            <h2>Bienvenido a la mesa.</h2><p class="intro">Crea tu cuenta de cliente para comenzar.</p>
            @if ($errors->any())<div class="alert">{{ $errors->first() }}</div>@endif
            <form action="{{ route('registro.store') }}" method="POST">@csrf
                <div class="form-grid">
                    <div class="field full"><label for="nombre_completo">Nombre completo</label><input type="text" class="@error('nombre_completo') is-invalid @enderror" id="nombre_completo" name="nombre_completo" value="{{ old('nombre_completo') }}" required maxlength="120" autocomplete="name" placeholder="Tu nombre">@error('nombre_completo')<div class="error">{{ $message }}</div>@enderror</div>
                    <div class="field full"><label for="correo">Correo electrónico</label><input type="email" class="@error('correo') is-invalid @enderror" id="correo" name="correo" value="{{ old('correo') }}" required autocomplete="email" placeholder="tu@correo.com">@error('correo')<div class="error">{{ $message }}</div>@enderror</div>
                    <div class="field"><label for="telefono_display">Teléfono <span class="hint">· opcional</span></label><input id="telefono_display" type="tel" placeholder="Número de teléfono" class="@error('telefono') is-invalid @enderror" style="padding-left:52px"><input type="hidden" id="telefono" name="telefono" value="{{ old('telefono') }}">@error('telefono')<div class="error">{{ $message }}</div>@enderror</div>
                    <div class="field"><label for="direccion">Dirección <span class="hint">· opcional</span></label><input type="text" class="@error('direccion') is-invalid @enderror" id="direccion" name="direccion" value="{{ old('direccion') }}" placeholder="Tu ubicación">@error('direccion')<div class="error">{{ $message }}</div>@enderror</div>
                    <div class="field"><label for="password">Contraseña</label><input type="password" class="@error('password') is-invalid @enderror" id="password" name="password" required autocomplete="new-password" placeholder="Crea una contraseña">@error('password')<div class="error">{{ $message }}</div>@enderror<div class="hint">Mínimo 8 caracteres, una letra y un número.</div></div>
                    <div class="field"><label for="password_confirmation">Confirmar contraseña</label><input type="password" class="@error('password_confirmation') is-invalid @enderror" id="password_confirmation" name="password_confirmation" required autocomplete="new-password" placeholder="Repítela aquí">@error('password_confirmation')<div class="error">{{ $message }}</div>@enderror</div>
                </div>
                <button type="submit" class="submit">Crear mi cuenta &rarr;</button>
            </form>
            <div class="switch">¿Ya tienes una cuenta? <a href="{{ route('login') }}">Inicia sesión</a></div>
        </main>
    </div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@23.3.2/build/css/intlTelInput.css">
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@23.3.2/build/js/intlTelInput.min.js"></script>
<script>
var input = document.querySelector("#telefono_display");
var hiddenInput = document.querySelector("#telefono");
var iti = window.intlTelInput(input, {
    initialCountry: "cr",
    preferredCountries: ["cr", "us", "mx", "gt", "hn", "ni", "pa", "sv"],
    separateDialCode: true,
    utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@23.3.2/build/js/utils.js"
});
if(hiddenInput.value){ iti.setNumber(hiddenInput.value); }
document.querySelector('form').addEventListener('submit', function(){
    hiddenInput.value = iti.getNumber();
});
</script>
</body>
</html>
