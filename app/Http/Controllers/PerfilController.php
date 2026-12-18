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
        if ($id == null) {
            $usuario = auth()->user();
            $usuario?->load('modulosMatriculados');
        } else {
            $usuario = User::with('modulosMatriculados')->findOrFail($id);
        }
        
        return view('perfil', ['id' => $id, 'usuario' => $usuario]);
    }
}
