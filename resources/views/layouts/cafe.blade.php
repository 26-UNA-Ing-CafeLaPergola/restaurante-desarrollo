<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Café-Restaurante La Pérgola') · La Pérgola</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#29251f;--muted:#827a6e;--cream:#f7f3eb;--paper:#fffdf8;--coffee:#633f2b;--coffee-dark:#442b20;--sage:#71816a;--line:#e9e1d5;--gold:#c89b58;--danger:#a3483f}
        *{box-sizing:border-box}body{margin:0;background:var(--cream);color:var(--ink);font:15px 'DM Sans',sans-serif}a{color:inherit;text-decoration:none}.topbar{background:var(--coffee-dark);color:#f9f3e8}.topbar-inner{max-width:1180px;margin:auto;min-height:78px;padding:0 26px;display:flex;align-items:center;justify-content:space-between;gap:24px}.brand{display:flex;align-items:center;gap:12px}.brand-mark{width:42px;height:42px;border:1px solid #d0ae79;border-radius:50%;display:grid;place-items:center;color:#e6c58f;font-size:21px}.brand-name{font:700 21px 'Playfair Display',serif;letter-spacing:.2px}.brand-sub{display:block;color:#cfbeaa;font-size:10px;letter-spacing:2px;text-transform:uppercase;margin-top:2px}.nav{display:flex;align-items:center;gap:20px;color:#e7dac9;font-size:13px}.nav a:hover{color:#e6c58f}.account{display:flex;align-items:center;gap:13px;border-left:1px solid #715644;padding-left:20px}.account small{display:block;color:#cdbca8;font-size:11px}.logout{font:600 12px 'DM Sans',sans-serif;color:#f5e8d5;background:transparent;border:1px solid #80634c;border-radius:20px;padding:9px 14px;cursor:pointer}.logout:hover{background:#75553d}.hero{background:linear-gradient(110deg,rgba(53,36,27,.96),rgba(87,59,39,.84)),radial-gradient(ellipse at 78% 0,#a68459,transparent 45%);color:#fff9ef}.hero-inner{max-width:1180px;margin:auto;padding:37px 26px 42px}.eyebrow{font-size:11px;color:#ddbd8c;text-transform:uppercase;letter-spacing:2px;font-weight:700}.hero h1{font:700 clamp(29px,4vw,42px) 'Playfair Display',serif;margin:8px 0}.hero p{margin:0;color:#e4d7c6;max-width:620px;line-height:1.6}.content{max-width:1180px;margin:-19px auto 0;padding:0 26px 50px;position:relative}.panel{background:var(--paper);border:1px solid var(--line);border-radius:15px;box-shadow:0 12px 35px rgba(54,39,23,.07);padding:26px;margin-bottom:22px}.panel-head{display:flex;justify-content:space-between;align-items:center;gap:18px;margin-bottom:22px}.panel h2{font:700 24px 'Playfair Display',serif;margin:0}.subtle{color:var(--muted);font-size:13px;margin:6px 0 0}.button{display:inline-flex;align-items:center;justify-content:center;gap:8px;background:var(--coffee);color:white;border:0;border-radius:9px;padding:11px 16px;font:600 13px 'DM Sans',sans-serif;cursor:pointer;transition:.15s}.button:hover{background:var(--coffee-dark);color:white;transform:translateY(-1px)}.button-light{background:#f1e9dc;color:var(--coffee)}.button-danger{background:#fff0ed;color:var(--danger)}.button-small{padding:8px 11px;font-size:12px}.stats{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:20px}.stat{padding:17px 19px;border-radius:12px;background:#f5efe5;border:1px solid #eee4d5}.stat-label{font-size:11px;text-transform:uppercase;letter-spacing:1px;color:var(--muted)}.stat-value{font:700 27px 'Playfair Display',serif;margin-top:5px}.table-wrap{overflow-x:auto}table{width:100%;border-collapse:collapse;white-space:nowrap}th{text-align:left;font-size:10px;letter-spacing:1px;text-transform:uppercase;color:#8f8577;padding:12px 13px;border-bottom:1px solid var(--line)}td{padding:14px 13px;border-bottom:1px solid #f0ebe3;font-size:13px}tbody tr:hover{background:#fcf9f3}.person{display:flex;align-items:center;gap:10px}.avatar{height:34px;width:34px;border-radius:50%;background:#eadbc5;color:var(--coffee);display:grid;place-items:center;font-weight:700}.person-name{font-weight:600}.person-email{font-size:11px;color:var(--muted);margin-top:3px}.badge{display:inline-block;border-radius:20px;padding:6px 10px;background:#edf0e9;color:#586b50;font-size:10px;font-weight:700;text-transform:capitalize}.badge-admin{background:#f4ead9;color:#85602f}.actions{display:flex;gap:7px;align-items:center}.inline-form{display:inline}.empty{text-align:center;color:var(--muted);padding:40px 10px}.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:17px}.field{margin-bottom:16px}.field.full{grid-column:1/-1}.field label{display:block;font-size:12px;font-weight:700;margin-bottom:7px}.field input,.field select,.field textarea{width:100%;border:1px solid #ded5c9;border-radius:8px;background:white;padding:12px 13px;font:14px 'DM Sans',sans-serif;color:var(--ink);outline:none}.field input:focus,.field select:focus,.field textarea:focus{border-color:#a78358;box-shadow:0 0 0 3px #a783581a}.field .error{color:#b3473e;font-size:11px;margin-top:5px}.field-hint{font-size:11px;color:var(--muted);margin-top:6px}.alert{border-radius:9px;padding:13px 16px;margin-bottom:17px;font-size:13px}.alert-success{background:#edf4e9;color:#48613f}.alert-error{background:#fbefec;color:#95453c}.footer{background:#30251e;color:#cabbab}.footer-inner{max-width:1180px;margin:auto;padding:23px 26px;display:flex;justify-content:space-between;gap:20px;font-size:11px}.footer strong{color:#f1dfc3;font:600 16px 'Playfair Display',serif}.footer-note{color:#a99a88}.welcome-card{display:grid;grid-template-columns:1.4fr 1fr;gap:30px;align-items:center}.welcome-card h2{font-size:30px}.welcome-note{background:#f5efe5;border-radius:12px;padding:20px;color:#65594c;line-height:1.7;font-size:13px}
        @media(max-width:760px){.topbar-inner{padding:15px 18px;flex-wrap:wrap}.nav{order:3;width:100%;padding-top:12px;border-top:1px solid #715644;gap:15px;flex-wrap:wrap}.account{margin-left:auto}.account>div{display:none}.hero-inner{padding:29px 19px 37px}.content{padding:0 15px 35px}.panel{padding:19px}.stats{grid-template-columns:1fr}.panel-head{align-items:flex-start;flex-direction:column}.form-grid{grid-template-columns:1fr}.field.full{grid-column:auto}.welcome-card{grid-template-columns:1fr}.footer-inner{padding:20px;flex-direction:column}}
    </style>
</head>
<body>
    @php($currentUser = auth()->user())
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="{{ $currentUser && $currentUser->rol === 'administrador' ? route('admin.usuarios') : route('cliente.inicio') }}">
                <span class="brand-mark">✳</span><span><span class="brand-name">Café-Restaurante</span><span class="brand-sub">La Pérgola · Café y cocina</span></span>
            </a>
            <nav class="nav">
                @if ($currentUser && $currentUser->rol === 'administrador')
                    <a href="{{ route('admin.usuarios') }}">Administración</a><a href="{{ route('admin.usuarios.create') }}">Nuevo usuario</a>
                @else
                    <a href="{{ route('cliente.inicio') }}">Mi espacio</a><a href="{{ route('welcome') }}">Inicio</a>
                @endif
            </nav>
            <div class="account"><div>{{ $currentUser->nombre_completo ?? 'Invitado' }}<small>{{ ucfirst($currentUser->rol ?? '') }}</small></div>
                @if ($currentUser)
                    <form action="{{ route('logout') }}" method="POST">@csrf<button class="logout" type="submit">Cerrar sesión</button></form>
                @endif
            </div>
        </div>
    </header>
    @hasSection('hero')<section class="hero"><div class="hero-inner">@yield('hero')</div></section>@endif
    <main class="content">@yield('content')</main>
    <footer class="footer"><div class="footer-inner"><div><strong>Café-Restaurante La Pérgola</strong><div class="footer-note">Un buen café siempre sabe mejor en compañía.</div></div><div class="footer-note">Café · Cocina · Buenos momentos</div></div></footer>
</body>
</html>
