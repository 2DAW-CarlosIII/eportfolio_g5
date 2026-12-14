<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PerfilController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(?int $id = null): View
    {
        if($id === null) {
            $usuario = auth()->user();
            $usuario?->load('modulosMatriculados');
        } else {
            $usuario = User::with('modulosMatriculados')->findOrFail($id);
        }

        return view('perfil', ['id' => $id, 'usuario' => $usuario]);
    }
}
