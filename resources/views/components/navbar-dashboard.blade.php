<nav class="bg-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center space-x-4 md:space-x-8">
                <!-- Hamburger Menu for Mobile -->
                <button @click="sidebarOpen = !sidebarOpen" class="md:hidden p-2 text-gray-500 hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 rounded-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <a href="@if(Str::startsWith(Route::currentRouteName(), 'admin.')) {{ route('admin.dashboard') }} @else {{ route('pedagang.dashboard') }} @endif" class="flex items-center space-x-2">
                    <div class="w-8 h-8 md:w-10 md:h-10 bg-gradient-to-br from-emerald-500 to-emerald-700 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <span class="font-bold text-lg md:text-xl text-gray-800 hidden sm:block">UMKM Medokan Ayu</span>
                </a>

                <div class="hidden md:flex items-center space-x-6">
                    @if(Str::startsWith(Route::currentRouteName(), 'admin.'))
                        <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-emerald-600 font-medium transition-colors {{ Route::currentRouteName() === 'admin.dashboard' ? 'text-emerald-600' : '' }}">Dashboard</a>
                        <a href="{{ route('admin.anggota') }}" class="text-gray-600 hover:text-emerald-600 font-medium transition-colors {{ Route::currentRouteName() === 'admin.anggota' ? 'text-emerald-600' : '' }}">Anggota</a>
                        <a href="{{ route('admin.stand') }}" class="text-gray-600 hover:text-emerald-600 font-medium transition-colors {{ Route::currentRouteName() === 'admin.stand' ? 'text-emerald-600' : '' }}">Stand</a>
                        <a href="{{ route('admin.event') }}" class="text-gray-600 hover:text-emerald-600 font-medium transition-colors {{ Route::currentRouteName() === 'admin.event' ? 'text-emerald-600' : '' }}">Event</a>
                        <a href="{{ route('admin.pinjaman') }}" class="text-gray-600 hover:text-emerald-600 font-medium transition-colors {{ Route::currentRouteName() === 'admin.pinjaman' ? 'text-emerald-600' : '' }}">Pinjaman</a>
                    @else
                        <a href="{{ route('pedagang.dashboard') }}" class="text-gray-600 hover:text-emerald-600 font-medium transition-colors {{ Route::currentRouteName() === 'pedagang.dashboard' ? 'text-emerald-600' : '' }}">Dashboard</a>
                        <a href="{{ route('pedagang.profil') }}" class="text-gray-600 hover:text-emerald-600 font-medium transition-colors {{ Route::currentRouteName() === 'pedagang.profil' ? 'text-emerald-600' : '' }}">Profil</a>
                        <a href="{{ route('pedagang.produk') }}" class="text-gray-600 hover:text-emerald-600 font-medium transition-colors {{ Route::currentRouteName() === 'pedagang.produk' ? 'text-emerald-600' : '' }}">Produk</a>
                        <a href="{{ route('pedagang.sewa-stand') }}" class="text-gray-600 hover:text-emerald-600 font-medium transition-colors {{ Route::currentRouteName() === 'pedagang.sewa-stand' ? 'text-emerald-600' : '' }}">Sewa Stand</a>
                        <a href="{{ route('pedagang.pinjaman') }}" class="text-gray-600 hover:text-emerald-600 font-medium transition-colors {{ Route::currentRouteName() === 'pedagang.pinjaman' ? 'text-emerald-600' : '' }}">Pinjaman</a>
                    @endif
                </div>
            </div>

            <div class="flex items-center space-x-3 md:space-x-4">
                <div class="flex items-center space-x-2 md:space-x-3">
                    <div class="w-8 h-8 md:w-10 md:h-10 bg-emerald-100 rounded-full flex items-center justify-center">
                        <svg class="w-4 h-4 md:w-5 md:h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <div class="hidden sm:block">
                        <p class="text-xs md:text-sm font-medium text-gray-700">{{ Str::startsWith(Route::currentRouteName(), 'admin.') ? 'Admin Karang Taruna' : (Auth::check() ? Auth::user()->name : 'Pedagang') }}</p>
                        <p class="text-[10px] md:text-xs text-gray-500">{{ Str::startsWith(Route::currentRouteName(), 'admin.') ? 'Administrator' : 'Pedagang' }}</p>
                    </div>
                </div>
                <!-- Logout Form -->
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-gray-100 hover:bg-red-50 text-gray-700 hover:text-red-600 px-3 py-1.5 md:px-4 md:py-2 rounded-lg text-sm md:text-base font-medium transition-colors">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
