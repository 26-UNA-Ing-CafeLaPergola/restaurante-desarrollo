@extends('layouts.cafe')

@section('title', 'AÃ±adir usuario')

@section('hero')
    <div class="eyebrow">Equipo La PÃ©rgola</div><h1>Una nueva persona en la mesa.</h1><p>Completa los datos para crear una cuenta y asignar su acceso.</p>
@endsection

@section('content')
    <section class="panel" style="max-width:820px;margin-inline:auto">
        <div class="panel-head"><div><h2>Crear cuenta</h2><p class="subtle">Los campos marcados son necesarios para dar acceso.</p></div><a href="{{ route('admin.usuarios') }}" class="button button-light">â† Volver al equipo</a></div>
        @if ($errors->any())<div class="alert alert-error">Revisa los campos marcados antes de continuar.</div>@endif
        <form action="{{ route('admin.usuarios.store') }}" method="POST">@csrf
            <div class="form-grid">
                <div class="field"><label for="nombre_completo">Nombre completo</label><input id="nombre_completo" data-testid="nombre_completo" name="nombre_completo" value="{{ old('nombre_completo') }}" required maxlength="120">@error('nombre_completo')<div class="error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="correo">Correo electrÃ³nico</label><input id="correo" data-testid="correo" type="email" name="correo" value="{{ old('correo') }}" required>@error('correo')<div class="error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="telefono">TelÃ©fono</label><input id="telefono" data-testid="telefono" name="telefono" value="{{ old('telefono') }}" maxlength="20">@error('telefono')<div class="error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="rol">Tipo de cuenta</label><select id="rol" data-testid="rol" name="rol" required><option value="">Selecciona un rol</option>@foreach (['administrador' => 'Administrador', 'mesero' => 'SalÃ³n', 'cocina' => 'Cocina', 'cliente' => 'Cliente'] as $value => $label)<option value="{{ $value }}" @selected(old('rol') === $value)>{{ $label }}</option>@endforeach</select>@error('rol')<div class="error">{{ $message }}</div>@enderror</div>
                <div class="field full"><label for="direccion">DirecciÃ³n</label><input id="direccion" data-testid="direccion" name="direccion" value="{{ old('direccion') }}" maxlength="255">@error('direccion')<div class="error">{{ $message }}</div>@enderror</div>
                <div class="field full"><label for="password">ContraseÃ±a temporal</label><input id="password" data-testid="password" type="password" name="password" required autocomplete="new-password"><div class="field-hint">MÃ­nimo 8 caracteres, con al menos una letra y un nÃºmero.</div>@error('password')<div class="error">{{ $message }}</div>@enderror</div>
            </div>
            <button class="button" type="submit" data-testid="btn-crear-usuario">Crear cuenta</button>
        </form>
    </section>
@endsection
