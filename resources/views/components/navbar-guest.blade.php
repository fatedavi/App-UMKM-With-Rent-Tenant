<nav class="bg-white shadow-md sticky top-0 z-50" x-data="{ open: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center space-x-8">
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-emerald-700 rounded-lg flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <span class="font-bold text-lg md:text-xl text-gray-800 truncate">UMKM Medokan Ayu</span>
                </a>

                <div class="hidden md:flex items-center space-x-6">
                    <a href="{{ route('home') }}" class="text-gray-600 hover:text-emerald-600 font-medium transition-colors {{ Route::currentRouteName() === 'home' ? 'text-emerald-600' : '' }}">Beranda</a>
                    <a href="{{ route('katalog') }}" class="text-gray-600 hover:text-emerald-600 font-medium transition-colors {{ Route::currentRouteName() === 'katalog' ? 'text-emerald-600' : '' }}">Katalog</a>
                    <a href="{{ route('event') }}" class="text-gray-600 hover:text-emerald-600 font-medium transition-colors {{ Route::currentRouteName() === 'event' ? 'text-emerald-600' : '' }}">Event</a>
                </div>
            </div>

            <div class="flex items-center space-x-4">
                <div class="hidden md:block">
                    <a href="{{ route('login') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-lg font-medium transition-colors shadow-md hover:shadow-lg">
                        Login
                    </a>
                </div>
                
                <!-- Hamburger Menu for Mobile -->
                <button @click="open = !open" class="md:hidden p-2 text-gray-500 hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 rounded-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="open" 
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="md:hidden bg-white border-t border-gray-100">
        <div class="px-4 pt-2 pb-4 space-y-1">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-md text-gray-600 hover:bg-emerald-50 hover:text-emerald-600 font-medium">Beranda</a>
            <a href="{{ route('katalog') }}" class="block px-3 py-2 rounded-md text-gray-600 hover:bg-emerald-50 hover:text-emerald-600 font-medium">Katalog</a>
            <a href="{{ route('event') }}" class="block px-3 py-2 rounded-md text-gray-600 hover:bg-emerald-50 hover:text-emerald-600 font-medium">Event</a>
            <hr class="my-2 border-gray-100">
            <a href="{{ route('login') }}" class="block px-3 py-2 rounded-md text-emerald-600 font-bold hover:bg-emerald-50">Login</a>
        </div>
    </div>
</nav>
