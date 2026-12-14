<?php

namespace App\Http\Controllers;

use App\Models\Evidencia;
use Illuminate\Http\Request;
use App\Http\Requests\EvidenciaRequest;
use Illuminate\View\View;

class EvidenciaController extends Controller
{

     public function index(Request $request): View
    {
        $consulta = Evidencia::orderBy('id');

        if ($request->filled('estado')) {
            $consulta->where('estado_validacion', $request->string('estado'));
        }
        return view('evidencias.index', ['evidencias' => $consulta->get()]);
    }

     public function show(int $id)
    {
        $evidencia = Evidencia::findOrFail($id);

        return view('evidencias.show', ['evidencia' => $evidencia, 'id' => $id]);
    }

    public function edit(int $id)
    {
        $evidencia = Evidencia::findOrFail($id);

        return view('evidencias.edit', [
            'evidencia' => $evidencia, 'id' => $id,
        ]);
    }

    public function create() {
        return view('evidencias.create');
    }

    public function store(EvidenciaRequest $request) {
        $datos = $request->validated();

        return redirect()->route('evidencias.index')->with('mensaje', "Evidencia «{$datos['descripcion']}» creada.");
    }

    public function update(EvidenciaRequest $request, $id) {
        $evidencia = Evidencia::findOrFail($id);
        $datos = $request->validated();

        return redirect()->route('evidencias.show', ['id' => $id])->with('mensaje', "Evidencia «{$datos['descripcion']}» actualizada.");
    }

}
