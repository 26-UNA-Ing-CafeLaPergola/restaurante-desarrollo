<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CrearUsuarioRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UsuarioController extends Controller
{
    /**
     * Roles internos que se pueden asignar desde la administración.
     */
    private const ROLES = ['administrador', 'mesero', 'cocina', 'cliente'];

    /**
     * Lista los usuarios del sistema con búsqueda y filtros (solo administradores).
     */
    public function index(Request $request): View
    {
        $filtros = [
            'buscar' => trim((string) $request->query('buscar', '')),
            'rol' => (string) $request->query('rol', ''),
            'estado' => (string) $request->query('estado', ''),
        ];

        $usuarios = User::query()
            ->when($filtros['buscar'] !== '', function ($query) use ($filtros) {
                $termino = '%'.$filtros['buscar'].'%';

                $query->where(function ($query) use ($termino) {
                    $query->where('nombre_completo', 'like', $termino)
                        ->orWhere('correo', 'like', $termino)
                        ->orWhere('telefono', 'like', $termino);
                });
            })
            ->when(in_array($filtros['rol'], self::ROLES, true), function ($query) use ($filtros) {
                $query->where('rol', $filtros['rol']);
            })
            ->when($filtros['estado'] === 'activo', fn ($query) => $query->where('activo', true))
            ->when($filtros['estado'] === 'inactivo', fn ($query) => $query->where('activo', false))
            ->when($filtros['estado'] === 'bloqueado', fn ($query) => $query->whereNotNull('bloqueado_hasta')->where('bloqueado_hasta', '>', now()))
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.usuarios.index', [
            'usuarios' => $usuarios,
            'filtros' => $filtros,
            'estadisticas' => [
                'total' => User::count(),
                'administradores' => User::where('rol', 'administrador')->count(),
                'clientes' => User::where('rol', 'cliente')->count(),
                'activos' => User::where('activo', true)->count(),
                'inactivos' => User::where('activo', false)->count(),
                'bloqueados' => User::whereNotNull('bloqueado_hasta')->where('bloqueado_hasta', '>', now())->count(),
            ],
        ]);
    }

    /**
     * Muestra el formulario de creación de un usuario interno.
     */
    public function create(): View
    {
        return view('admin.usuarios.create');
    }

    public function edit(User $usuario): View
    {
        return view('admin.usuarios.edit', compact('usuario'));
    }

    /**
     * Crea un usuario interno (administrador, mesero o cocina).
     */
    public function store(CrearUsuarioRequest $request): RedirectResponse
    {
        User::create([
            'nombre_completo' => $request->nombre_completo,
            'correo' => $request->correo,
            'password' => Hash::make($request->password),
            'rol' => $request->rol,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
        ]);

        return redirect()->route('admin.usuarios')->with('mensaje', 'Usuario creado correctamente.');
    }

    public function update(Request $request, User $usuario): RedirectResponse
    {
        $datos = $request->validate([
            'nombre_completo' => ['required', 'string', 'max:120'],
            'correo' => ['required', 'string', 'email:rfc', 'max:150', 'unique:users,correo,'.$usuario->id],
            'telefono' => ['nullable', 'string', 'max:20'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'rol' => ['required', 'string', 'in:'.implode(',', self::ROLES)],
            'password' => ['nullable', 'string', 'min:8', 'regex:/^(?=.*[A-Za-z])(?=.*\\d).+$/'],
        ], [
            'correo.unique' => 'Ese correo ya está registrado.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.regex' => 'La contraseña debe contener al menos una letra y un número.',
        ]);

        if (! empty($datos['password'])) {
            $datos['password'] = Hash::make($datos['password']);
        } else {
            unset($datos['password']);
        }

        $usuario->update($datos);

        return redirect()->route('admin.usuarios')->with('mensaje', 'Los datos del usuario se actualizaron.');
    }

    /**
     * Activa o desactiva una cuenta sin eliminarla (baja lógica).
     */
    public function cambiarEstado(User $usuario): RedirectResponse
    {
        if ($usuario->is(auth()->user())) {
            return redirect()->route('admin.usuarios')
                ->with('error', 'No puedes desactivar tu propia cuenta mientras estás conectado.');
        }

        $esUltimoAdministradorActivo = $usuario->esAdministrador()
            && $usuario->estaActivo()
            && User::where('rol', 'administrador')->where('activo', true)->count() <= 1;

        if ($esUltimoAdministradorActivo) {
            return redirect()->route('admin.usuarios')
                ->with('error', 'Debe existir al menos un administrador activo en el sistema.');
        }

        $usuario->activo = ! $usuario->estaActivo();
        $usuario->save();

        $mensaje = $usuario->activo
            ? 'La cuenta de '.$usuario->nombre_completo.' se activó correctamente.'
            : 'La cuenta de '.$usuario->nombre_completo.' se desactivó correctamente.';

        return redirect()->route('admin.usuarios')->with('mensaje', $mensaje);
    }

    /**
     * Desbloquea una cuenta bloqueada por múltiples intentos fallidos.
     */
    public function desbloquear(User $usuario): RedirectResponse
    {
        $usuario->reiniciarIntentosFallidos();

        return redirect()->route('admin.usuarios')
            ->with('mensaje', 'La cuenta de '.$usuario->nombre_completo.' ha sido desbloqueada.');
    }

    /**
     * Exporta el listado de usuarios a formato CSV respetando los filtros activos.
     */
    public function exportar(Request $request): StreamedResponse
    {
        $filtros = [
            'buscar' => trim((string) $request->query('buscar', '')),
            'rol' => (string) $request->query('rol', ''),
            'estado' => (string) $request->query('estado', ''),
        ];

        $usuarios = User::query()
            ->when($filtros['buscar'] !== '', function ($query) use ($filtros) {
                $termino = '%'.$filtros['buscar'].'%';

                $query->where(function ($query) use ($termino) {
                    $query->where('nombre_completo', 'like', $termino)
                        ->orWhere('correo', 'like', $termino)
                        ->orWhere('telefono', 'like', $termino);
                });
            })
            ->when(in_array($filtros['rol'], self::ROLES, true), function ($query) use ($filtros) {
                $query->where('rol', $filtros['rol']);
            })
            ->when($filtros['estado'] === 'activo', fn ($query) => $query->where('activo', true))
            ->when($filtros['estado'] === 'inactivo', fn ($query) => $query->where('activo', false))
            ->when($filtros['estado'] === 'bloqueado', fn ($query) => $query->whereNotNull('bloqueado_hasta')->where('bloqueado_hasta', '>', now()))
            ->orderBy('id')
            ->get();

        $nombreArchivo = 'usuarios_pergola_'.now()->format('Ymd_His').'.csv';

        return response()->streamDownload(function () use ($usuarios) {
            $handle = fopen('php://output', 'w');

            // BOM UTF-8 para compatibilidad directa con Microsoft Excel en Windows
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            // Encabezados del archivo CSV
            fputcsv($handle, [
                'ID',
                'Nombre Completo',
                'Correo Electrónico',
                'Teléfono',
                'Dirección',
                'Rol',
                'Estado',
                'Último Acceso',
                'IP Último Acceso',
                'Fecha de Registro',
            ]);

            foreach ($usuarios as $usuario) {
                $estadoTexto = $usuario->estaBloqueada()
                    ? 'Bloqueada'
                    : ($usuario->estaActivo() ? 'Activa' : 'Inactiva');

                fputcsv($handle, [
                    $usuario->id,
                    $usuario->nombre_completo,
                    $usuario->correo,
                    $usuario->telefono ?? '',
                    $usuario->direccion ?? '',
                    ucfirst($usuario->rol),
                    $estadoTexto,
                    $usuario->ultimo_login_at ? $usuario->ultimo_login_at->format('Y-m-d H:i:s') : 'Sin registros',
                    $usuario->ip_ultimo_login ?? 'N/D',
                    $usuario->created_at ? $usuario->created_at->format('Y-m-d H:i:s') : '',
                ]);
            }

            fclose($handle);
        }, $nombreArchivo, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function destroy(User $usuario): RedirectResponse
    {
        if ($usuario->is(auth()->user())) {
            return redirect()->route('admin.usuarios')->with('error', 'No puedes eliminar tu propia cuenta mientras estás conectado.');
        }

        $usuario->delete();

        return redirect()->route('admin.usuarios')->with('mensaje', 'Usuario eliminado correctamente.');
    }
}
