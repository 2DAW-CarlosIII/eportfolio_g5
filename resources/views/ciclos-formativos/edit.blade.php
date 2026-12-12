<x-layout :id="$cicloFormativo->id">
    <h1>Modificar ciclo formativo {{ $cicloFormativo->id }}</h1>
    <p><strong>Familia Profesional</strong> {{ $familia?->codigo }}</p>
    <p>{{ $cicloFormativo->nombre }}</p>
    <x-formulario-ciclos-formativos :ciclo-formativo="$cicloFormativo" :codigo-familia="$familia?->codigo" :action="route('ciclos-formativos.update', $cicloFormativo->id)" metodo="PUT" boton="Modificar ciclo formativo" />
</x-layout>