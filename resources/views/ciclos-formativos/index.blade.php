<x-layout titulo="Ciclos formativos">
    Hay {{ $ciclosFormativos->count() }} ciclos formativos disponibles.
    <ul>
        <li><a style="margin: 0.5rem;" href="{{ route('ciclos-formativos.index', ['grado' => 'superior']) }}" class="hover:underline inline-block rounded bg-slate-800 px-3 py-1.5 text-white">Grado Superior</a></li>
        <li><a style="margin: 0.5rem;" href="{{ route('ciclos-formativos.index', ['grado' => 'medio']) }}" class="hover:underline inline-block rounded bg-slate-800 px-3 py-1.5 text-white">Grado Medio</a></li>
        <li><a style="margin: 0.5rem;" href="{{ route('ciclos-formativos.index', ['grado' => 'basico']) }}" class="hover:underline inline-block rounded bg-slate-800 px-3 py-1.5 text-white">Grado básico</a></li>
    </ul>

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