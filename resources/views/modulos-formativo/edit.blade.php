<x-layout :id="$moduloFormativo->id">
    <h1>Modificar módulo formativo {{ $moduloFormativo->id }}</h1>
    <p>{{ $moduloFormativo->nombre }}</p>
    <form action="{{ route('modulos-formativos.update', ['id' => $moduloFormativo->id]) }}" method="POST">
        @csrf
        @method('PUT')
        <x-modulo-formativo-form :moduloFormativo="$moduloFormativo" :codigoCiclo="$codigoCiclo" />
        
    </form>
    
</x-layout>