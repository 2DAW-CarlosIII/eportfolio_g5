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
        $familiasProfesionales = FamiliaProfesional::orderBy('nombre')->get();

        if ($request->filled('buscar')) {
            $familiasProfesionales = FamiliaProfesional::where('nombre', 'like', '%' . $request->input('buscar') . '%')->orderBy('nombre')->get();
        }

        return view('familias-profesionales.index', [
            'familiasProfesionales' => $familiasProfesionales,
        ]);
    }

    public function show(int $id): View
    {
        $familiaProfesional = FamiliaProfesional::findOrFail($id);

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
