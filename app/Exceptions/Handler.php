<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    /**
     * Render an exception into an HTTP response.
     *
     * Cuando no hay sesión activa se redirige al login. Para invitados se usa
     * un mensaje neutro ("Inicia sesión para continuar."); solo si existe un
     * usuario autenticado en sesión se informa sobre una posible expiración
     * por inactividad.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return mixed
     */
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
