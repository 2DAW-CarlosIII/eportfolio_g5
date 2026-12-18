<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Http\Requests\FamiliaProfesionalRequest;
use App\Models\FamiliaProfesional;

class FamiliaProfesionalController extends Controller
{

    public function index(Request $request): View
    {
        $consulta = FamiliaProfesional::withCount('ciclos')->orderBy('nombre');

        if ($request->filled('buscar')) {
            $consulta->where('nombre', 'like', '%' . $request->input('buscar') . '%');
        }


        return view('familias-profesionales.index', [
            'familiasProfesionales' => $consulta->get(),
        ]);
    }

    public function show(int $id): View
    {
        $familiaProfesional = FamiliaProfesional::with('ciclos')->findOrFail($id);

        return view('familias-profesionales.show', [
            'familiaProfesional' => $familiaProfesional,
            'id' => $id,
        ]);
    }

    public function create(): View
    {
        return view('familias-profesionales.create');
    }

    public function edit(int $id): View
    {
        $familiaProfesional = FamiliaProfesional::findOrFail($id);

        return view('familias-profesionales.edit', [
            'familiaProfesional' => $familiaProfesional,
            'id' => $id,
        ]);
    }

    public function store(FamiliaProfesionalRequest $request)
    {
        $datos = $request->validated();
        return redirect()->route('familias-profesionales.index')->with('mensaje', 'Familia profesional «' . $request->nombre . '» creada.');
    }

    public function update(FamiliaProfesionalRequest $request, int $id)
    {
        $familiaProfesional = FamiliaProfesional::findOrFail($id);
        $datos = $request->validated();
        
        return redirect()->route('familias-profesionales.show', ['id' => $id])->with('mensaje', 'Familia profesional «' . $request->nombre . '» actualizada.');
    }

}
