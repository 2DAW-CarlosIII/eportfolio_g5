<x-layout titulo="Módulos formativos">
    @auth
        <x-sendit.boton :href="route('modulos-formativos.create')">
            Añadir módulo formativo
        </x-sendit.boton>
    @endauth
    <p class="mb-4 font-semibold">Módulos: {{ $modulosFormativos->count() }} · Total de horas: {{ $horas }}</p>
    <ul class="grid gap-4 sm:grid-cols-2">
    @forelse ($modulosFormativos as $moduloFormativo)
    <x-tarjeta-modulo-formativo-listado :moduloFormativo="$moduloFormativo" :id="$moduloFormativo->id" />
    @empty
        <li>Todavía no hay Módulos formativos.</li>
    @endforelse
    </ul>
</x-layout>