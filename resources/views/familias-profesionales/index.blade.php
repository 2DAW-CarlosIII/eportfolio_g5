<x-layout titulo="Familias profesionales">
    @auth
        <x-sendit.boton :href="route('familias-profesionales.create')">
            Añadir Familia Profesional
        </x-sendit.boton>
    @endauth

    <form method="GET" action="{{ route('familias-profesionales.index') }}" class="mb-4">
        <label for="buscar" class="block font-semibold">Buscar familia profesional:</label>
        <input type="text" name="buscar" id="buscar" value="{{ request('buscar') }}" class="mt-1 w-full rounded border p-2">
        <button type="submit" class="mt-2 rounded bg-blue-500 px-4 py-2 text-white hover:bg-blue-600">Buscar</button>
    </form>

    <p class="mb-4">Mostrando {{ $familiasProfesionales->count() }} familias profesionales.</p>

    <ul class="grid gap-4 sm:grid-cols-2">
    @forelse ($familiasProfesionales as $familiaProfesional)
        <x-tarjeta-familia-profesional-listado :familiaProfesional="$familiaProfesional" :id="$familiaProfesional->id" />
    @empty
        <li>Todavía no hay Familias Profesionales.</li>
    @endforelse
        <h2 class="text-xl font-bold mt-4">{{ $familiaProfesional->nombre }}</h2>
    </ul>
</x-layout>

