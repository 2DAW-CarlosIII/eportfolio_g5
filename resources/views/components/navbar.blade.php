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

      <div class="flex items-center gap-2">
        @auth
        <span class="text-gray-600">{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="text-gray-600 hover:text-gray-900">Salir</button>
        </form>
        @endauth

        @guest
          <a href="{{ route('login') }}" class="text-sm py-1 px-4 border rounded-xl">
          Entrar
          </a>
          <a href="{{ route('register') }}" class="text-sm py-1 px-4 border rounded-xl">
          Registrarse
          </a>
        @endguest
        

        <a href="" class="text-sm py-1 px-4 border rounded-xl bg-white text-black">
          Contact
        </a>
      </div>
    </div>
</nav>
