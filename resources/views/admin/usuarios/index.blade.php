@extends('layouts.cafe')

@section('title', 'Administración de equipo')

@section('hero')
    <div class="eyebrow">Espacio de administración</div>
    <h1>Un equipo que hace buenos momentos.</h1>
    <p>Gestiona las cuentas y los accesos de las personas que forman parte de La Pérgola.</p>
@endsection

@section('content')
    <div class="stats">
        <div class="stat"><div class="stat-label">Personas en el equipo</div><div class="stat-value">{{ $estadisticas['total'] }}</div></div>
        <div class="stat"><div class="stat-label">Cuentas activas</div><div class="stat-value">{{ $estadisticas['activos'] }}</div></div>
        <div class="stat"><div class="stat-label">Cuentas inactivas</div><div class="stat-value">{{ $estadisticas['inactivos'] }}</div></div>
        <div class="stat"><div class="stat-label">Cuentas bloqueadas</div><div class="stat-value">{{ $estadisticas['bloqueados'] }}</div></div>
    </div>

    <section class="panel">
        <div class="panel-head">
            <div><h2>Personas y accesos</h2><p class="subtle">Crea, actualiza, filtra y administra las cuentas de tu restaurante.</p></div>
            <div class="actions">
                <a href="{{ route('admin.usuarios.exportar', request()->query()) }}" class="button button-light" data-testid="btn-exportar-usuarios">📥 Exportar CSV</a>
                <a href="{{ route('admin.usuarios.create') }}" class="button" data-testid="btn-nuevo-usuario">+ Añadir usuario</a>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.usuarios') }}" data-testid="filtro-usuarios" style="display:grid;grid-template-columns:minmax(180px,1.6fr) repeat(2,minmax(130px,.8fr)) auto;gap:12px;align-items:end;margin-bottom:22px">
            <div class="field" style="margin-bottom:0">
                <label for="buscar">Buscar</label>
                <input id="buscar" name="buscar" value="{{ $filtros['buscar'] }}" placeholder="Nombre, correo o teléfono" data-testid="buscar-usuario">
            </div>
            <div class="field" style="margin-bottom:0">
                <label for="rol">Rol</label>
                <select id="rol" name="rol">
                    <option value="">Todos</option>
                    @foreach (['administrador' => 'Administrador', 'mesero' => 'Salón', 'cocina' => 'Cocina', 'cliente' => 'Cliente'] as $value => $label)
                        <option value="{{ $value }}" @selected($filtros['rol'] === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field" style="margin-bottom:0">
                <label for="estado">Estado</label>
                <select id="estado" name="estado">
                    <option value="">Todos</option>
                    <option value="activo" @selected($filtros['estado'] === 'activo')>Activas</option>
                    <option value="inactivo" @selected($filtros['estado'] === 'inactivo')>Inactivas</option>
                    <option value="bloqueado" @selected($filtros['estado'] === 'bloqueado')>Bloqueadas</option>
                </select>
            </div>
            <div class="actions">
                <button class="button" type="submit">Filtrar</button>
                <a class="button button-light" href="{{ route('admin.usuarios') }}">Limpiar</a>
            </div>
        </form>

@if (session('mensaje'))
    <div class="alert alert-success" id="flash-msg">{{ session('mensaje') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-error" id="flash-msg">{{ session('error') }}</div>
@endif
        <div class="table-wrap">
            <table>
                <thead><tr><th>Persona</th><th>Teléfono</th><th>Rol</th><th>Estado</th><th>Último acceso</th><th>Acciones</th></tr></thead>
                <tbody>
                    @forelse ($usuarios as $usuario)
                        <tr data-testid="fila-usuario" data-correo="{{ $usuario->correo }}">
                            <td><div class="person"><span class="avatar">{{ mb_strtoupper(mb_substr($usuario->nombre_completo, 0, 1)) }}</span><span><span class="person-name">{{ $usuario->nombre_completo }}</span><span class="person-email">{{ $usuario->correo }}</span></span></div></td>
                            <td>{{ $usuario->telefono ?: '—' }}</td>
                            <td><span class="badge {{ $usuario->rol === 'administrador' ? 'badge-admin' : '' }}">{{ $usuario->rol }}</span></td>
                            <td>
                                @if ($usuario->estaBloqueada())
                                    <span class="badge" style="background:#fff3cd;color:#856404" data-testid="estado-usuario">Bloqueada</span>
                                @elseif ($usuario->estaActivo())
                                    <span class="badge" style="background:#eaf1e8;color:#355333" data-testid="estado-usuario">Activa</span>
                                @else
                                    <span class="badge" style="background:#faeeec;color:#8f342b" data-testid="estado-usuario">Inactiva</span>
                                @endif
                            </td>
                            <td><span class="subtle" data-testid="ultimo-acceso">{{ $usuario->ultimo_acceso_formateado }}</span></td>
                            <td><div class="actions">
                                <a class="button button-light button-small" href="{{ route('admin.usuarios.edit', $usuario) }}">Editar</a>
                                @if ($usuario->estaBloqueada())
                                    <form class="inline-form" action="{{ route('admin.usuarios.desbloquear', $usuario) }}" method="POST">@csrf @method('PATCH')
                                        <button class="button button-light button-small" type="submit" data-testid="btn-desbloquear">Desbloquear</button>
                                    </form>
                                @endif
                                @if ($usuario->id !== auth()->id())
                                    <form class="inline-form" action="{{ route('admin.usuarios.estado', $usuario) }}" method="POST">@csrf @method('PATCH')
                                        <button class="button button-light button-small" type="submit" data-testid="btn-estado">{{ $usuario->estaActivo() ? 'Desactivar' : 'Activar' }}</button>
                                    </form>
                                    <form class="inline-form" action="{{ route('admin.usuarios.destroy', $usuario) }}" method="POST" onsubmit="return confirm('¿Eliminar esta cuenta?')">@csrf @method('DELETE')<button class="button button-danger button-small" type="submit">Eliminar</button></form>
                                @endif
                            </div></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty">No se encontraron personas con los filtros seleccionados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($usuarios->hasPages())
            <div style="margin-top:18px">{{ $usuarios->links() }}</div>
        @endif
    </section>
@if (session('mensaje') || session('error'))
<script>
    setTimeout(function(){
        var el = document.getElementById('flash-msg');
        if(el){
            el.style.transition = 'opacity 0.8s ease, max-height 0.8s ease, margin 0.8s ease, padding 0.8s ease';
            el.style.overflow = 'hidden';
            el.style.maxHeight = el.scrollHeight + 'px';

            requestAnimationFrame(function(){
                el.style.opacity = '0';
                el.style.maxHeight = '0px';
                el.style.marginTop = '0px';
                el.style.marginBottom = '0px';
                el.style.paddingTop = '0px';
                el.style.paddingBottom = '0px';
            });

            setTimeout(function(){
                el.remove();
            }, 850);
        }
    }, 4000);
</script>
@endif
@endsection
