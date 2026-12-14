<x-layout :titulo="'Detalles del modulo formativo ' . $moduloFormativo->nombre">
    <x-tarjeta-modulo-formativo-detalle :moduloFormativo="$moduloFormativo" :id="$moduloFormativo->id" :codigoCiclo="$codigoCiclo"/>
</x-layout>