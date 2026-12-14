<x-layout :titulo="'Listado de evidencias'">
    <h2 class="text-2xl font-semibold">
                Listado de evidencias
    </h2>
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