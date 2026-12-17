<x-layout :id="$id">
    <h1>Perfil</h1>
    <p class="text-3xl"> 
        @isset($id)
            Perfil del usuario {{ $id }}
        @else
            Mi perfil 
        @endisset
    </p>
    @if($usuario)
        <p>Nombre de usuario: {{ $usuario->name }}</p>
        <br>
        <h2 class="text-2xl">Lista de módulos matriculados: </h2>
        <br>
        <ul class="list-disc list-inside">
            @foreach ($usuario->modulosMatriculados as $modulo)
                <li>{{ $modulo->nombre }}</li>
            @endforeach
        </ul>
    @else
        <p>No se inició sesión.</p>
    @endif
    
</x-layout>
