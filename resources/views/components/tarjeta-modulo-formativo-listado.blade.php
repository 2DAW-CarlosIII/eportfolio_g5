@props(['moduloFormativo', 'id', 'codigoCiclo' => null])

<li class="rounded-lg bg-white p-4 shadow">
    <div class="space-y-3 sm:col-span-2">
        <h2 class="text-2xl font-semibold">{{ $moduloFormativo->nombre }}</h2>
        <p><strong>Ciclo formativo</strong> {{ $moduloFormativo->ciclo?->codigo ?? $codigoCiclo }}</p>

        <div class="gap-3 pt-2">
            <x-sendit.boton :href="route('modulos-formativos.show', $moduloFormativo->id)">
                Ver detalles del módulo formativo con código {{ $moduloFormativo->ciclo?->codigo ?? $codigoCiclo }}
            </x-sendit.boton>
        </div>
    </div>
</li>