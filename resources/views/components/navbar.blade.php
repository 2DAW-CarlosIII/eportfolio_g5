<nav class="sticky top-0 z-50 px-8 py-4 bg-[#0d0e11] border-b border-gray-800">
    <div class="flex items-center text-white justify-between mx-auto w-full max-w-7xl">
      <a href="/" class="flex items-center gap-2">
        <i class="bi bi-send-fill text-xl text-[#cff245]"></i> <span>SendIt</span>
      </a>
      <nav class="hidden md:flex text-sm gap-8">
        <a href="{{ route('evidencias.index') }}" class="hover:underline">Evidencias</a>
        <a href="{{ route('familias-profesionales.index') }}" class="hover:underline">Familias Profesionales</a>
        <a href="{{ route('ciclos-formativos.index') }}" class="hover:underline">Ciclos Formativos</a>
        <a href="{{ route('modulos-formativos.index') }}" class="hover:underline">Modulos Formativos</a>
      </nav>
      <div class="flex items-center gap-4 text-sm">
        @auth
            <div class="flex items-center gap-3 pl-4 border-l border-gray-800">
                <!-- Nombre del usuario -->
                <span class="text-gray-300 font-medium flex items-center gap-1.5">
                    <i class="bi bi-person-circle text-[#cff245]"></i>
                    {{ auth()->user()->name }}
                </span>

                <!-- Botón Salir -->
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="text-xs px-3 py-1.5 rounded-lg bg-red-500/10 text-red-400 border border-red-500/20 hover:bg-red-500/20 hover:text-red-300 transition cursor-pointer">
                        Salir
                    </button>
                </form>
            </div>
        @endauth

        @guest
            <div class="flex items-center gap-3 pl-4 border-l border-gray-800">
                <!-- Botón Entrar (Sutil) -->
                <a href="{{ route('login') }}" class="text-gray-300 hover:text-white transition px-2 py-1">
                    Entrar
                </a>

                <!-- Botón Registrarse (Destacado con tu color de acento) -->
                <a href="{{ route('register') }}" class="px-4 py-1.5 rounded-xl bg-[#cff245] text-[#0d0e11] font-semibold hover:bg-[#bce032] transition shadow-sm">
                    Registrarse
                </a>
            </div>
        @endguest
    </div>
      <a href="" class="text-sm py-1 px-4 border rounded-xl">
        Contact
      </a>
    </div>
</nav>
