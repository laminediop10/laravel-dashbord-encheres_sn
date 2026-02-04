<x-app-layout>
    <div class="flex min-h-screen bg-gray-100 dark:bg-gray-900">

        <!-- SIDEBAR -->
        <aside class="w-64 bg-white dark:bg-gray-800 shadow-lg flex flex-col">

            <!-- USER -->
            <div class="p-6 border-b dark:border-gray-700 text-center">
                @if(Auth::user()->avatar)
                    <img src="{{ asset('storage/' . Auth::user()->avatar) }}"
                         class="w-20 h-20 rounded-full mx-auto mb-3 object-cover">
                @else
                    <div class="w-20 h-20 rounded-full bg-gray-300 mx-auto mb-3 flex items-center justify-center">
                        <svg class="w-10 h-10 text-gray-500" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 12c2.7 0 5-2.3 5-5s-2.3-5-5-5-5 2.3-5 5 2.3 5 5 5zm0 2c-3.3 0-10 1.7-10 5v2h20v-2c0-3.3-6.7-5-10-5z"/>
                        </svg>
                    </div>
                @endif

                <h2 class="font-bold text-lg text-gray-800 dark:text-gray-200">
                    {{ Auth::user()->name }}
                </h2>
                <p class="text-sm text-gray-500">{{ Auth::user()->email }}</p>
            </div>

            <!-- MENU -->
            <nav class="flex-1 px-4 py-6 space-y-2">
                <a href="{{ route('dashboard') }}"
                   class="block px-4 py-2 rounded hover:bg-gray-200 dark:hover:bg-gray-700">
                    🏠 Dashboard
                </a>

                <a href="{{ route('bids.user') }}"
                   class="block px-4 py-2 rounded hover:bg-gray-200 dark:hover:bg-gray-700">
                    💰 Mes enchères
                </a>

                <a href="{{ route('items.index') }}"
                   class="block px-4 py-2 rounded hover:bg-gray-200 dark:hover:bg-gray-700">
                    🔨 Enchérir
                </a>

                <a href="{{ route('profile.edit') }}"
                   class="block px-4 py-2 rounded hover:bg-gray-200 dark:hover:bg-gray-700">
                    👤 Profil
                </a>
            </nav>

            <!-- LOGOUT -->
            <form method="POST" action="{{ route('logout') }}" class="p-4 border-t dark:border-gray-700">
                @csrf
                <button class="w-full text-left px-4 py-2 text-red-600 rounded hover:bg-red-100 dark:hover:bg-red-800">
                    🚪 Déconnexion
                </button>
            </form>

        </aside>

        <!-- CONTENU -->
        <main class="flex-1 p-8">
            @yield('content')
        </main>

    </div>
</x-app-layout>
