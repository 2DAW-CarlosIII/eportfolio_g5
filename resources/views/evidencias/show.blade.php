<x-layout :titulo="'Evidencia ' . $evidencia->id" :id="$evidencia->id">
    <x-tarjeta-evidencia-detalle :evidencia="$evidencia" :id="$evidencia->id"/>
</x-layout>