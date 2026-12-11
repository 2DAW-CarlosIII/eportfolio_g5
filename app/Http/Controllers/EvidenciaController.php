<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\EvidenciaRequest;

class EvidenciaController extends Controller
{
    public function index()
    {
        return view('evidencias.index', ['evidencias' => $this->evidencias]);
    }

    public function show($id)
    {
        abort_unless(isset($this->evidencias[$id]), 404);

        return view('evidencias.show', ['evidencia' => $this->evidencias[$id],
            'id' => $id,]);
    }

    public function edit($id)
    {
        abort_unless(isset($this->evidencias[$id]), 404);

        return view('evidencias.edit', [
            'evidencia' => $this->evidencias[$id],
            'id' => $id,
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
        abort_unless(isset($this->evidencias[$id]), 404);
        $datos = $request->validated();

        return redirect()->route('evidencias.show', ['id' => $id])->with('mensaje', "Evidencia «{$datos['descripcion']}» actualizada.");
    }

}
