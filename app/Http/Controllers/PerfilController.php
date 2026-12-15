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
            $user = auth()->user();
            $user?->load('modulosMatriculados');
        } else {
            $user = User::with('modulosMatriculados')->findOrFail($id);
        }
        return view('perfil', ['id' => $id, 'user' => $user]);
    }
}
