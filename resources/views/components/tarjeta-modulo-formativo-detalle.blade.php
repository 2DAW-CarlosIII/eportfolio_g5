@props(['moduloFormativo', 'id', 'codigoCiclo' => null])

<li class="rounded-lg bg-white p-4 shadow">
    <div class="space-y-3 sm:col-span-2">
        <h2 class="text-2xl font-semibold">
            <a href="{{ route('modulos-formativos.show', $moduloFormativo->id) }}"> {{ $moduloFormativo->nombre }}</a>
        </h2>
        <p><strong>Código</strong> {{ $moduloFormativo->codigo }}</p>
        <p><strong>Código Ciclo Formativo</strong> {{ $moduloFormativo->ciclo?->codigo ?? $codigoCiclo }}</p>
        <p><strong>Ciclo Formativo</strong> {{ $moduloFormativo->ciclo?->nombre ?? '' }}</p>
        <p><strong>Docente</strong> {{ $moduloFormativo->docente ? trim($moduloFormativo->docente->nombre . ' ' . $moduloFormativo->docente->apellidos) : 'Sin docente asignado' }}</p>
        <p><strong>Curso Escolar</strong> {{ $moduloFormativo->curso_escolar }}</p>
        <p><strong>Centro</strong> {{ $moduloFormativo->centro }}</p>
        <p><strong>Descripción</strong> {{ $moduloFormativo->descripcion }}</p>

        <div class="flex gap-3 pt-2">
            @auth
                <x-sendit.boton :href="route('modulos-formativos.edit', $moduloFormativo->id)">
                    Editar Módulo Formativo
                </x-sendit.boton>
            @endauth
            <x-sendit.boton :href="route('modulos-formativos.index')">
                Volver al listado
            </x-sendit.boton>
        </div>
    </div>
</li>