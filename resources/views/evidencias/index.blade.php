<x-layout :titulo="'Listado de evidencias'">
    <h2 class="text-2xl font-semibold">
                Listado de evidencias
    </h2>
    <p>Hay un total de {{ $evidencias->count() }} evidencias.</p>
    <p><a href="{{ route('evidencias.index', ['estado' => 'validada']) }}" class="text-blue-500 hover:underline">Estado 'validada'</a></p>
    <p><a href="{{ route('evidencias.index', ['estado' => 'pendiente']) }}" class="text-blue-500 hover:underline">Estado 'pendiente'</a></p>
    <p><a href="{{ route('evidencias.index', ['estado' => 'asignada']) }}" class="text-blue-500 hover:underline">Estado 'asignada'</a></p>
    <ul class="grid gap-4 sm:grid-cols-2">
        
        @forelse ($evidencias as $id => $evidencia)
            <x-tarjeta-evidencia-listado :evidencia="$evidencia" :id="$evidencia->id" />
        @empty
            <li>Todavía no hay Evidencias.</li>
        @endforelse
    </ul>
    @auth
        
    
    <a href="{{ route('evidencias.create') }}" class="hover:underline">Añadir evidencia</a>
    @endauth
</x-layout>