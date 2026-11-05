<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    protected $levels = [
        //
    ];

    protected $dontReport = [
        //
    ];

    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    public function render($request, Throwable $e)
    {
        if ($e instanceof AuthenticationException && ! $request->expectsJson()) {
            $mensaje = is_null(auth()->user())
                ? 'Inicia sesión para continuar.'
                : 'Su sesión ha expirado por inactividad. Por favor, inicia sesión de nuevo.';

            return redirect()->guest(route('login'))->with('mensaje', $mensaje);
        }

        return parent::render($request, $e);
    }
}
