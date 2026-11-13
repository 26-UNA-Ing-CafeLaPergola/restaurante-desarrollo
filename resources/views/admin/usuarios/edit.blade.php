@extends('layouts.cafe')

@section('title', 'Editar usuario')

@section('hero')
    <div class="eyebrow">Equipo La Pérgola</div><h1>Actualizar los detalles.</h1><p>Modifica el perfil, el rol o la contraseña de esta cuenta.</p>
@endsection

@section('content')
    <section class="panel" style="max-width:820px;margin-inline:auto">
        <div class="panel-head"><div><h2>Editar {{ $usuario->nombre_completo }}</h2><p class="subtle">Deja la contraseña en blanco si quieres conservarla.</p></div><a href="{{ route('admin.usuarios') }}" class="button button-light">&larr; Volver al equipo</a></div>
        @if ($errors->any())<div class="alert alert-error">Revisa los campos marcados antes de continuar.</div>@endif
        <form action="{{ route('admin.usuarios.update', $usuario) }}" method="POST">@csrf @method('PUT')
            <div class="form-grid">
                <div class="field"><label for="nombre_completo">Nombre completo</label><input id="nombre_completo" data-testid="nombre_completo" name="nombre_completo" value="{{ old('nombre_completo', $usuario->nombre_completo) }}" required maxlength="120">@error('nombre_completo')<div class="error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="correo">Correo electrónico</label><input id="correo" data-testid="correo" type="email" name="correo" value="{{ old('correo', $usuario->correo) }}" required>@error('correo')<div class="error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="telefono_display">Teléfono</label><input id="telefono_display" type="tel" placeholder="Número de teléfono" style="padding-left:52px"><input type="hidden" id="telefono" name="telefono" data-testid="telefono" value="{{ old('telefono', $usuario->telefono) }}">@error('telefono')<div class="error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="rol">Tipo de cuenta</label><select id="rol" data-testid="rol" name="rol" required>@foreach (['administrador' => 'Administrador', 'mesero' => 'Salón', 'cocina' => 'Cocina', 'cliente' => 'Cliente'] as $value => $label)<option value="{{ $value }}" @selected(old('rol', $usuario->rol) === $value)>{{ $label }}</option>@endforeach</select>@error('rol')<div class="error">{{ $message }}</div>@enderror</div>
                <div class="field full"><label for="direccion">Dirección</label><input id="direccion" data-testid="direccion" name="direccion" value="{{ old('direccion', $usuario->direccion) }}" maxlength="255">@error('direccion')<div class="error">{{ $message }}</div>@enderror</div>
                <div class="field full"><label for="password">Nueva contraseña <span class="field-hint">(opcional)</span></label><div style="position:relative"><input id="password" data-testid="password" type="password" name="password" autocomplete="new-password" style="padding-right:42px"><button type="button" onclick="var i=document.getElementById('password');i.type=i.type==='password'?'text':'password'" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#697467;font-size:16px" title="Mostrar/ocultar contraseña">👁</button></div><div class="field-hint">Si la cambias: mínimo 8 caracteres, con al menos una mayúscula, una minúscula y un número.</div>@error('password')<div class="error">{{ $message }}</div>@enderror</div>
            </div>
            <button class="button" type="submit" data-testid="btn-guardar-usuario">Guardar cambios</button>
        </form>
    </section>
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
@endsection
