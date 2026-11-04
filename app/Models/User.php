<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nombre_completo',
        'correo',
        'password',
        'telefono',
        'direccion',
        'rol',
        'activo',
        'intentos_fallidos',
        'bloqueado_hasta',
        'ultimo_login_at',
        'ip_ultimo_login',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'correo_verified_at' => 'datetime',
        'bloqueado_hasta' => 'datetime',
        'ultimo_login_at' => 'datetime',
        'intentos_fallidos' => 'integer',
        'activo' => 'boolean',
    ];

    /**
     * El identificador de autenticación es el correo (en lugar del email).
     */
    /**
     * El modelo usa la columna "password" para la contraseña (bcrypt).
     */
    public function getAuthPassword()
    {
        return $this->password;
    }

    /**
     * El "route key" para usar el correo como identificador público.
     */
    public function getRouteKeyName()
    {
        return 'correo';
    }

    /**
     * Determina si el usuario tiene rol de administrador.
     */
    public function esAdministrador()
    {
        return $this->rol === 'administrador';
    }

    /**
     * Determina si la cuenta está habilitada para iniciar sesión.
     *
     * Si la columna no existe o viene nula se considera activa, de modo que
     * los registros anteriores a la migración siguen funcionando.
     */
    public function estaActivo()
    {
        return (bool) ($this->activo ?? true);
    }

    /**
     * Determina si la cuenta está bloqueada temporalmente.
     */
    public function estaBloqueada()
    {
        return ! is_null($this->bloqueado_hasta) && $this->bloqueado_hasta->gt(now());
    }

    /**
     * Reinicia el contador de intentos fallidos y el bloqueo de la cuenta.
     */
    public function reiniciarIntentosFallidos()
    {
        $this->intentos_fallidos = 0;
        $this->bloqueado_hasta = null;

        return $this->save();
    }

    /**
     * Registra un intento fallido de inicio de sesión y aplica el bloqueo
     * temporal cuando se alcanza el máximo de intentos permitidos.
     */
    public function registrarIntentoFallido()
    {
        $this->intentos_fallidos = (int) $this->intentos_fallidos + 1;

        if ($this->intentos_fallidos >= (int) config('auth_usuarios.max_intentos_fallidos')) {
            $this->bloqueado_hasta = now()->addMinutes((int) config('auth_usuarios.minutos_bloqueo'));
        }

        return $this->save();
    }

    /**
     * Retorna la fecha y hora del último acceso formateada, o 'Sin registros'.
     */
    public function getUltimoAccesoFormateadoAttribute(): string
    {
        return $this->ultimo_login_at
            ? $this->ultimo_login_at->format('d/m/Y H:i')
            : 'Sin registros';
    }
}
