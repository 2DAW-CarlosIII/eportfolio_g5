<x-layout :id="$id">
    <h1>Perfil</h1>
    <p> 
        @isset($id)
            Perfil del usuario {{ $id }}
        @else
            Mi perfil 
        @endisset
    </p>

    @if ($user)
        <p><strong>{{ $user->name }}</strong></p>
        <h3>Modulos Matriculados</h3>
        <ul>
            @forelse ($user->modulosMatriculados as $modulo)
                <li>{{ $modulo->nombre }}</li>
                @empty
                <li>No esta matriculado en ningún módulo.</li>
            @endforelse
        </ul>
    @else
        <p>No has iniciado sesión.</p>
    @endif
</x-layout>
