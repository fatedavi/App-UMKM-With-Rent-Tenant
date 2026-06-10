@php
    $currentRoute = Route::currentRouteName();
@endphp

<!-- Mobile overlay -->
<div x-show="sidebarOpen" 
     x-transition:enter="transition-opacity ease-linear duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-linear duration-300"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @click="sidebarOpen = false" 
     class="fixed inset-0 z-30 bg-gray-900/50 block md:hidden" style="display: none;"></div>

<aside class="fixed left-0 top-16 h-[calc(100vh-4rem)] w-64 bg-white border-r border-gray-200 shadow-sm z-40 transform transition-transform duration-300 md:translate-x-0"
       :class="{'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen}">
    <div class="flex flex-col h-full">
        <div class="p-4 border-b border-gray-100">
            <div class="flex items-center space-x-3 p-3 bg-blue-50 rounded-lg">
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center overflow-hidden">
                    <span class="text-blue-700 font-bold text-lg">{{ substr(Auth::user()->name ?? 'P', 0, 1) }}</span>
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-800">{{ Auth::user()->name ?? 'Pedagang' }}</p>
                    <p class="text-xs text-blue-600 truncate max-w-[130px]">{{ Auth::user()->nama_toko ?? 'Toko' }}</p>
                </div>
            </div>
        </div>

        <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
            <a href="{{ route('pedagang.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors {{ $currentRoute === 'pedagang.dashboard' ? 'bg-emerald-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                <span class="font-medium">Dashboard</span>
            </a>

            <a href="{{ route('pedagang.profil') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors {{ $currentRoute === 'pedagang.profil' ? 'bg-emerald-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                <span class="font-medium">Profil Usaha</span>
            </a>

            <a href="{{ route('pedagang.produk') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors {{ $currentRoute === 'pedagang.produk' ? 'bg-emerald-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
                <span class="font-medium">Kelola Produk</span>
            </a>

            <a href="{{ route('pedagang.stand-saya') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors {{ $currentRoute === 'pedagang.stand-saya' ? 'bg-emerald-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-medium">Stand Saya</span>
                @php $myStandCount = \App\Models\SewaStand::where('user_id', Auth::id())->where('status_pembayaran', 'lunas')->count(); @endphp
                @if($myStandCount > 0)
                    <span class="ml-auto bg-emerald-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">{{ $myStandCount }}</span>
                @endif
            </a>

            <a href="{{ route('pedagang.sewa-stand') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors {{ $currentRoute === 'pedagang.sewa-stand' ? 'bg-emerald-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                <span class="font-medium">Pesan Stand</span>
            </a>

            <a href="{{ route('pedagang.pinjaman') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors {{ $currentRoute === 'pedagang.pinjaman' ? 'bg-emerald-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                <span class="font-medium">Pengajuan Pinjaman</span>
            </a>
        </nav>

        <div class="p-4 border-t border-gray-100">
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg text-red-600 hover:bg-red-50 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    <span class="font-medium">Keluar</span>
                </button>
            </form>
        </div>
    </div>
</aside>
