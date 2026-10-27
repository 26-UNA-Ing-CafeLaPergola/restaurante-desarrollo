@extends('layouts.cafe')

@section('title', 'Administración de equipo')

@section('hero')
    <div class="eyebrow">Espacio de administración</div>
    <h1>Un equipo que hace buenos momentos.</h1>
    <p>Gestiona las cuentas y los accesos de las personas que forman parte de La Pérgola.</p>
@endsection

@section('content')
    @if (session('mensaje'))<div class="alert alert-success">{{ session('mensaje') }}</div>@endif
    @if (session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif

    <div class="stats">
        <div class="stat"><div class="stat-label">Personas en el equipo</div><div class="stat-value">{{ $usuarios->count() }}</div></div>
        <div class="stat"><div class="stat-label">Administradores</div><div class="stat-value">{{ $usuarios->where('rol', 'administrador')->count() }}</div></div>
        <div class="stat"><div class="stat-label">Clientes</div><div class="stat-value">{{ $usuarios->where('rol', 'cliente')->count() }}</div></div>
    </div>

    <section class="panel">
        <div class="panel-head">
            <div><h2>Personas y accesos</h2><p class="subtle">Crea, actualiza y administra las cuentas de tu restaurante.</p></div>
            <a href="{{ route('admin.usuarios.create') }}" class="button">＋ Añadir usuario</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Persona</th><th>Teléfono</th><th>Rol</th><th>Acciones</th></tr></thead>
                <tbody>
                    @forelse ($usuarios as $usuario)
                        <tr>
                            <td><div class="person"><span class="avatar">{{ mb_strtoupper(mb_substr($usuario->nombre_completo, 0, 1)) }}</span><span><span class="person-name">{{ $usuario->nombre_completo }}</span><span class="person-email">{{ $usuario->correo }}</span></span></div></td>
                            <td>{{ $usuario->telefono ?: '—' }}</td>
                            <td><span class="badge {{ $usuario->rol === 'administrador' ? 'badge-admin' : '' }}">{{ $usuario->rol }}</span></td>
                            <td><div class="actions"><a class="button button-light button-small" href="{{ route('admin.usuarios.edit', $usuario) }}">Editar</a>
                                @if ($usuario->id !== auth()->id())
                                    <form class="inline-form" action="{{ route('admin.usuarios.destroy', $usuario) }}" method="POST" onsubmit="return confirm('¿Eliminar esta cuenta?')">@csrf @method('DELETE')<button class="button button-danger button-small" type="submit">Eliminar</button></form>
                                @endif
                            </div></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="empty">Aún no hay personas registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
