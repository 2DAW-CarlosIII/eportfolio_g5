<?php

namespace App\Http\Controllers;

use App\Http\Requests\CicloFormativoRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\CicloFormativo;
use App\Models\FamiliaProfesional;

class CicloFormativoController extends Controller
{
    public function index(Request $request): View {

    $consulta = CicloFormativo::orderBy('nombre');

    if($request->filled('texto')) {
        $consulta->where('nombre', 'like', "%{$request->input('texto')}%")->orWhere('descripcion', 'like', "%{$request->input('texto')}%");
    }

    if($request->filled('grado')) {
        $consulta->where('grado', $request->input('grado'));
    }

        return view('ciclos-formativos.index', ['ciclosFormativos' => $consulta->get(), 'gradoSeleccionado' => $request->input('grado')]);
    }

    public function show(int $id): View {

        $cicloFormativo = CicloFormativo::findOrFail($id);
        $familia = FamiliaProfesional::find($cicloFormativo->familia_profesional_id);

        return view('ciclos-formativos.show', [
            'cicloFormativo' => $cicloFormativo,
            'familia' => $familia,
        ]);
    }

    public function create(): View {
        return view('ciclos-formativos.create');
    }

    public function edit(int $id): View {
        $cicloFormativo = CicloFormativo::findOrFail($id);
        $familia = FamiliaProfesional::find($cicloFormativo->familia_profesional_id);

        return view('ciclos-formativos.edit', [
            'cicloFormativo' => $cicloFormativo,
            'familia' => $familia,
        ]);
    }

    public function store(CicloFormativoRequest $request): RedirectResponse
    {
        $datos = $request->validated();

        return redirect()->route('ciclos-formativos.index')
            ->with('mensaje', "Ciclo formativo «{$datos['nombre']}» creado.");
    }

    public function update(CicloFormativoRequest $request, int $id): RedirectResponse
    {
        $cicloFormativo = CicloFormativo::findOrFail($id);

        $datos = $request->validated();

        return redirect()->route('ciclos-formativos.show', $cicloFormativo->id)
                ->with('mensaje', "Ciclo formativo «{$datos['nombre']}» actualizado.");
    }

    
    
}
