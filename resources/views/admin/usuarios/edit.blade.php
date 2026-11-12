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
                <div class="field"><label for="telefono">Teléfono</label><input id="telefono" data-testid="telefono" name="telefono" value="{{ old('telefono', $usuario->telefono) }}" maxlength="20">@error('telefono')<div class="error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="rol">Tipo de cuenta</label><select id="rol" data-testid="rol" name="rol" required>@foreach (['administrador' => 'Administrador', 'mesero' => 'Salón', 'cocina' => 'Cocina', 'cliente' => 'Cliente'] as $value => $label)<option value="{{ $value }}" @selected(old('rol', $usuario->rol) === $value)>{{ $label }}</option>@endforeach</select>@error('rol')<div class="error">{{ $message }}</div>@enderror</div>
                <div class="field full"><label for="direccion">Dirección</label><input id="direccion" data-testid="direccion" name="direccion" value="{{ old('direccion', $usuario->direccion) }}" maxlength="255">@error('direccion')<div class="error">{{ $message }}</div>@enderror</div>
                <div class="field full"><label for="password">Nueva contraseña <span class="field-hint">(opcional)</span></label><input id="password" data-testid="password" type="password" name="password" autocomplete="new-password"><div class="field-hint">Si la cambias, usa al menos 8 caracteres, con una letra y un número.</div>@error('password')<div class="error">{{ $message }}</div>@enderror</div>
            </div>
            <button class="button" type="submit" data-testid="btn-guardar-usuario">Guardar cambios</button>
        </form>
    </section>
@endsection
