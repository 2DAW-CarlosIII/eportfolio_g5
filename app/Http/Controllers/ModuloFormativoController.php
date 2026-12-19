<?php

namespace App\Http\Controllers;


use App\Http\Requests\ModuloFormativoRequest;
use App\Models\CicloFormativo;
use App\Models\ModuloFormativo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ModuloFormativoController extends Controller
{
    public function index(Request $request): View
    {
        $consulta = ModuloFormativo::with('ciclo')->orderBy('nombre');

        if ($request->filled('curso')) {
            $consulta->where('curso_escolar', $request->string('curso'));
        }

        $modulosFormativos = $consulta->get();

        return view('modulos-formativo.index', ['modulosFormativos' => $modulosFormativos, 'horas' => $modulosFormativos->sum('horas_totales')]);
    }
    
    public function show(int $id): View
    {
        $moduloFormativo = ModuloFormativo::with('ciclo')->findOrFail($id);

        $codigoCiclo = CicloFormativo::find($moduloFormativo->ciclo_formativo_id)?->codigo;

        return view('modulos-formativo.show', ['moduloFormativo' => $moduloFormativo, 'id' => $moduloFormativo->id, 'codigoCiclo' => $codigoCiclo,
        ]);
    }

    public function create(): View
    {
        return view('modulos-formativo.create');
    }

    public function edit(int $id): View
    {
        $moduloFormativo = ModuloFormativo::findOrFail($id);

        $codigoCiclo = CicloFormativo::find($moduloFormativo->ciclo_formativo_id)?->codigo;

        return view('modulos-formativo.edit', ['moduloFormativo' => $moduloFormativo, 'id' => $moduloFormativo->id, 'codigoCiclo' => $codigoCiclo]);
    }

    public function store(ModuloFormativoRequest $request): RedirectResponse
    {
        $datos = $request->validated();

        return redirect()->route('modulos-formativos.index')->with('mensaje', 'Módulo formativo «' . $datos['nombre'] . '» creado.');
    }

    public function update(ModuloFormativoRequest $request, $id): RedirectResponse
    {
        $datos = $request->validated();

        ModuloFormativo::findOrFail($id);

        return redirect()->route('modulos-formativos.show', $id)->with('mensaje', 'Módulo formativo «' . $datos['nombre'] . '» actualizado.');
    }
}
