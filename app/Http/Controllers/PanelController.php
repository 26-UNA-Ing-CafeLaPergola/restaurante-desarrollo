<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PanelController extends Controller
{
    /**
     * Panel mínimo post-login: muestra el nombre y el rol del usuario.
     */
    public function index(): View
    {
        $user = auth()->user();

        if (is_null($user)) {
            return redirect()->route('login');
        }

        return view('panel', [
            'user' => $user,
        ]);
    }
}
