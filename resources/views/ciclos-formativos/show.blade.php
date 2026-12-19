<x-layout :titulo="'Vista detalle Ciclos Formativos' . $cicloFormativo->id">
    @isset($cicloFormativo)
        <ul class="grid grid-cols-1 gap-4 w-auto">
            <x-tarjeta-ciclo-formativo-detalle :cicloFormativo="$cicloFormativo" :familia="$cicloFormativo->familia" :modulos="$cicloFormativo->modulos"/>
        </ul>
    @endisset
</x-layout>