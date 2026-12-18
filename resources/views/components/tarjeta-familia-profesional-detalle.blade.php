@props(['familiaProfesional', 'id'])

    <li class="rounded-lg bg-white p-4 shadow">

        <div class="space-y-3 sm:col-span-2">
            <h2 class="text-2xl font-semibold">
                <a href="{{ route('familias-profesionales.show', $id) }}"> {{ $familiaProfesional['nombre'] }}</a>
            </h2>
            <p><strong>Código</strong> {{ $familiaProfesional['codigo'] }}</p>
            <p><strong>Descripción</strong> {{ $familiaProfesional['descripcion'] }}</p>

            <h3 class="text-xl font-semibold">Ciclos</h3>
            @forelse ($familiaProfesional->ciclos as $ciclo)
                <p>{{ $ciclo->codigo }} · {{ $ciclo->nombre }}</p>
            @empty
                <p>Esta familia no tiene ciclos.</p>
            @endforelse

            <div class="flex gap-3 pt-2">
                @auth
                    <x-sendit.boton :href="route('familias-profesionales.edit', $id)">
                        Editar Familia Profesional
                    </x-sendit.boton>
                @endauth
                <x-sendit.boton :href="route('familias-profesionales.index')" alt>
                    Volver al listado
                </x-sendit.boton>
            </div>
        </div>
    </li>

