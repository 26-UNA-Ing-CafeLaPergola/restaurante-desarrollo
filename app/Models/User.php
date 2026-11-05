<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    use Notifiable;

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

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'correo_verified_at' => 'datetime',
        'bloqueado_hasta' => 'datetime',
        'ultimo_login_at' => 'datetime',
        'intentos_fallidos' => 'integer',
        'activo' => 'boolean',
    ];

    public function getAuthPassword()
    {
        return $this->password;
    }

    public function getRouteKeyName()
    {
        return 'correo';
    }

    public function esAdministrador()
    {
        return $this->rol === 'administrador';
    }

    public function estaActivo()
    {
        return (bool) ($this->activo ?? true);
    }

    public function estaBloqueada()
    {
        return ! is_null($this->bloqueado_hasta) && $this->bloqueado_hasta->gt(now());
    }

    public function reiniciarIntentosFallidos()
    {
        $this->intentos_fallidos = 0;
        $this->bloqueado_hasta = null;

        return $this->save();
    }

    public function registrarIntentoFallido()
    {
        $this->intentos_fallidos = (int) $this->intentos_fallidos + 1;

        if ($this->intentos_fallidos >= (int) config('auth_usuarios.max_intentos_fallidos')) {
            $this->bloqueado_hasta = now()->addMinutes((int) config('auth_usuarios.minutos_bloqueo'));
        }

        return $this->save();
    }

    public function getUltimoAccesoFormateadoAttribute(): string
    {
        return $this->ultimo_login_at
            ? $this->ultimo_login_at->format('d/m/Y H:i')
            : 'Sin registros';
    }
}
