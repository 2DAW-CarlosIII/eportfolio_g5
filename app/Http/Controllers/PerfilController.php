<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class PerfilController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, $id = null)
    {   
        if ($id === null) {
            $usuarioActual = auth()->user();
        } else {
            $usuarioActual = User::with('modulosMatriculados')->findOrFail($id);
        }
        return view('perfil', ['id' => $id, 'usuarioActual' => $usuarioActual]);
    }
}
