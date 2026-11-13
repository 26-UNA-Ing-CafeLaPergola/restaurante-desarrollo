@extends('layouts.cafe')

@section('title', 'Mi Perfil')

@section('hero')
    <div class="eyebrow">Mi Cuenta</div>
    <h1>Perfil de usuario</h1>
    <p>Consulta tus datos personales registrados en Café-Restaurante La Pérgola.</p>
@endsection

@section('content')
    <section class="panel" style="max-width:680px;margin-inline:auto">
        <div class="panel-head">
            <div>
                <h2>Información personal</h2>
                <p class="subtle">Datos vinculados a tu cuenta.</p>
            </div>
            <a href="{{ route('cliente.inicio') }}" class="button button-light">&larr; Volver al inicio</a>
        </div>

        <div style="display:grid;gap:18px;background:#fbfaf8;border:1px solid #eee8dc;border-radius:12px;padding:24px;margin-bottom:24px">
            <div style="display:flex;align-items:center;gap:16px;border-bottom:1px solid #ece4d4;padding-bottom:16px">
                <span class="avatar" style="width:52px;height:52px;font-size:20px">{{ mb_strtoupper(mb_substr($user->nombre_completo, 0, 1)) }}</span>
                <div>
                    <span style="display:block;font-size:18px;font-weight:700;color:var(--pergola-dark)">{{ $user->nombre_completo }}</span>
                    <span class="badge" style="margin-top:4px">{{ ucfirst($user->rol) }}</span>
                </div>
            </div>

            <div class="form-grid" style="gap:16px;margin:0">
                <div>
                    <span style="color:var(--muted);font-size:11px;text-transform:uppercase;letter-spacing:1px;display:block;margin-bottom:4px">Correo electrónico</span>
                    <strong style="color:var(--ink);font-size:14px">{{ $user->correo }}</strong>
                </div>
                <div>
                    <span style="color:var(--muted);font-size:11px;text-transform:uppercase;letter-spacing:1px;display:block;margin-bottom:4px">Teléfono</span>
                    <strong style="color:var(--ink);font-size:14px">{{ $user->telefono ?: 'No registrado' }}</strong>
                </div>
                <div class="field full" style="margin:0">
                    <span style="color:var(--muted);font-size:11px;text-transform:uppercase;letter-spacing:1px;display:block;margin-bottom:4px">Dirección</span>
                    <strong style="color:var(--ink);font-size:14px">{{ $user->direccion ?: 'No registrada' }}</strong>
                </div>
            </div>
        </div>

        <div style="display:flex;justify-content:flex-end">
            <a href="{{ route('cliente.editar') }}" class="button" data-testid="btn-editar-perfil">Editar información &rarr;</a>
        </div>
    </section>
@endsection
