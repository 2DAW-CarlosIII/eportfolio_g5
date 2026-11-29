<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class EvidenciaRequest extends FormRequest
{

    public function authorize(): bool {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array {    
        return [
            'estudiante_id' => ['required', 'integer', 'min:1'],
            'tarea_id' => ['required', 'integer', 'min:1'],
            'url' => ['required', 'url', 'max:2048'],
            'descripcion' => ['required', 'string'],
            'estado_validacion' => ['required', 'in:validada,pendiente,rechazada,asignada'],
        ];
    }

    public function messages(): array {
        return [
            'estudiante_id.required' => 'El campo estudiante_id es obligatorio.',
            'estudiante_id.integer' => 'El campo estudiante_id debe ser un número entero.',
            'estudiante_id.min' => 'El campo estudiante_id debe ser mayor o igual a 1.',
            'tarea_id.required' => 'El campo tarea_id es obligatorio.',
            'tarea_id.integer' => 'El campo tarea_id debe ser un número entero.',
            'tarea_id.min' => 'El campo tarea_id debe ser mayor o igual a 1.',
            'url.required' => 'La dirección de la evidencia no es una URL válida.',
            'url.url' => 'La dirección de la evidencia no es una URL válida.',
            'url.max' => 'La dirección de la evidencia no puede superar los 2048 caracteres.',
            'descripcion.required' => 'El campo descripcion es obligatorio.',
            'descripcion.string' => 'El campo descripcion debe ser una cadena de texto.',
            'estado_validacion.required' => 'El campo estado_validacion es obligatorio.',
            'estado_validacion.in' => 'El campo estado_validacion debe ser uno de los siguientes valores: validada, pendiente, rechazada, asignada.',
        ];
    }

    
}