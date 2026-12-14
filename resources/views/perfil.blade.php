<x-layout :id="$id">
    <h1>Perfil</h1>
    <p> 
        @isset($id)
            Perfil del usuario {{ $id }}
        @else
            Mi perfil 
        @endisset
    </p>

    @if ($usuario)
        <p><strong>{{ $usuario->name }}</strong></p>

        <h3 class="font-semibold">Módulos matriculados</h3>
        <ul>
            @forelse ($usuario->modulosMatriculados as $modulo)
                <li>{{ $modulo->nombre }}</li>
            @empty
                <li>No está matriculado en ningún módulo.</li>
            @endforelse
        </ul>
    @else
        <p>No has iniciado sesión.</p>
    @endif
</x-layout>
