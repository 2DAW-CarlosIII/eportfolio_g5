<x-layout titulo="Ciclos formativos">
    Hay {{ $ciclosFormativos->count() }} ciclos formativos disponibles.
    
    @auth
    <a href="{{ route('ciclos-formativos.create') }}" class="mt-4 inline-block rounded bg-slate-800 px-3 py-1.5 text-white">Dar de alta un ciclo formativo</a>
    @endauth
    <ul class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
        @forelse ($ciclosFormativos as $cicloFormativo)
            <x-tarjeta-ciclo-formativo-listado :cicloFormativo="$cicloFormativo" />  
        @empty
            <li>Todavía no hay ciclos formativos disponibles.</li>
        @endforelse
    </ul>
</x-layout>