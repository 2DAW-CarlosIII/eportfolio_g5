@props(['cicloFormativo', 'familia'=>null])

    <li class="rounded-lg bg-white p-4 shadow">

        <div class="space-y-3 sm:col-span-2">
            <h2 class="text-2xl font-semibold">
                <a href="{{ route('ciclos-formativos.show', $cicloFormativo->id) }}"> {{ $cicloFormativo->nombre }}</a>
            </h2>
            <p><strong>Código</strong> {{ $cicloFormativo->codigo }}</p>
            <p><strong>Familia Profesional</strong> {{ $familia ? $familia->codigo : 'No asignada' }}</p>
            <div @class([
                'font-bold',
                'text-blue-700' => $cicloFormativo->grado === 'basico',
                'text-yellow-700' => $cicloFormativo->grado === 'medio',
                'text-orange-700' => $cicloFormativo->grado === 'superior',
                ])>{{ $cicloFormativo->grado }}
            </div>
            <p><strong>Descripción</strong> {{ $cicloFormativo->descripcion }}</p>

            <div class="flex gap-3 pt-2">
                @auth
                <x-sendit.boton :href="route('ciclos-formativos.edit', $cicloFormativo->id)">
                    Editar Ciclo Formativo
                </x-sendit.boton>
                @endauth
                <x-sendit.boton :href="route('ciclos-formativos.index')" alt>
                    Volver al listado
                </x-sendit.boton>
            </div>
        </div>
    </li>