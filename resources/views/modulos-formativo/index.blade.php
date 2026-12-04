<x-layout titulo="Módulos formativos">
    @auth
        <x-sendit.boton :href="route('modulos-formativos.create')">
            Añadir módulo formativo
        </x-sendit.boton>
    @endauth
    <ul class="grid gap-4 sm:grid-cols-2">
    @forelse ($modulosFormativos as $id => $moduloFormativo)
    <x-tarjeta-modulo-formativo-listado :moduloFormativo="$moduloFormativo" :id="$id" />
    @empty
        <li>Todavía no hay Módulos formativos.</li>
    @endforelse
    </ul>
</x-layout>