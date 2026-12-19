<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\View\View;

class PerfilController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, $id = null): View
    {   
        if ($id === null) {
            $usuarioActual = auth()->user()->load('modulosMatriculados');
        } else {
            $usuarioActual = User::with('modulosMatriculados')->findOrFail($id);
        }
        return view('perfil', ['id' => $id, 'usuarioActual' => $usuarioActual]);
    }
}
