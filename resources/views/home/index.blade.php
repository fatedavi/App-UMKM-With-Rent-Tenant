@extends('layouts.app')

@section('title', 'Beranda - UMKM Medokan Ayu')

@section('content')



<section class="relative bg-gradient-to-br from-emerald-600 via-emerald-700 to-emerald-800 text-white overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
            <defs>
                <pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse">
                    <path d="M 10 0 L 0 0 0 10" fill="none" stroke="white" stroke-width="0.5"/>
                </pattern>
            </defs>
            <rect width="100" height="100" fill="url(#grid)"/>
        </svg>
    </div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-32 relative">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div class="text-center md:text-left">
                <div class="inline-flex items-center bg-white/20 backdrop-blur-sm rounded-full px-4 py-2 mb-6">
                    <span class="w-2 h-2 bg-emerald-400 rounded-full mr-2 animate-pulse"></span>
                    <span class="text-xs sm:text-sm font-medium">Program Smart Economy Surabaya</span>
                </div>
                
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight mb-6">
                    Medokan Ayu<br>
                    <span class="text-emerald-300">Digital Hub</span>
                </h1>
                
                <p class="text-base sm:text-lg md:text-xl text-emerald-100 mb-8 leading-relaxed max-w-xl mx-auto md:mx-0">
                    Mendukung pertumbuhan ekonomi digital untuk pelaku UMKM di Kelurahan Medokan Ayu. 
                    Wadah bagi pedagang tradisional untuk berkembang di era digital.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                    <a href="{{ route('katalog') }}" class="inline-flex items-center justify-center bg-white text-emerald-700 px-8 py-4 rounded-xl font-bold hover:bg-emerald-50 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                        <span>Jelajahi Produk</span>
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                    <a href="{{ route('event') }}" class="inline-flex items-center justify-center border-2 border-white text-white px-8 py-4 rounded-xl font-bold hover:bg-white/10 transition-all">
                        Lihat Event
                    </a>
                </div>
            </div>
            
            <div class="hidden md:grid grid-cols-2 gap-4">
                <div class="space-y-4">
                    <img src="https://picsum.photos/seed/hero1/300/200" alt="Produk UMKM" class="rounded-2xl shadow-2xl transform hover:scale-105 transition-transform">
                    <img src="https://picsum.photos/seed/hero2/300/150" alt="Produk UMKM" class="rounded-2xl shadow-2xl transform hover:scale-105 transition-transform">
                </div>
                <div class="space-y-4 pt-8">
                    <img src="https://picsum.photos/seed/hero3/300/150" alt="Produk UMKM" class="rounded-2xl shadow-2xl transform hover:scale-105 transition-transform">
                    <img src="https://picsum.photos/seed/hero4/300/200" alt="Produk UMKM" class="rounded-2xl shadow-2xl transform hover:scale-105 transition-transform">
                </div>
            </div>
        </div>
    </div>
    
    <div class="absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-gray-50 to-transparent"></div>
</section>

<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Tentang Program</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Program pengembangan UMKM Medokan Ayu merupakan bagian dari konsep Smart City Surabaya dengan fokus pada Smart Economy</p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-shadow">
                <div class="w-16 h-16 bg-emerald-100 rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Visi</h3>
                <p class="text-gray-600">Menciptakan ekosistem usaha mikro dan kecil yang modern, berdaya saing, dan terintegrasi dengan teknologi digital untuk kemandirian ekonomi masyarakat.</p>
            </div>
            
            <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-shadow">
                <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Misi</h3>
                <p class="text-gray-600">Memberikan pelatihan, pendampingan, dan akses permodalan untuk meningkatkan kapasitas dan kapabilitas pelaku UMKM Medokan Ayu.</p>
            </div>
            
            <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-shadow">
                <div class="w-16 h-16 bg-amber-100 rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Tujuan</h3>
                <p class="text-gray-600">Meningkatkan kesejahteraan ekonomi pedagang, memperluas pangsa pasar, dan mendukung pertumbuhan ekonomi lokal yang berkelanjutan.</p>
            </div>
        </div>
    </div>
</section>

<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-12">
            <div>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-2">Event Mendatang</h2>
                <p class="text-gray-600">Berbagai event dan bazar UMKM yang akan datang</p>
            </div>
            <a href="{{ route('event') }}" class="mt-4 md:mt-0 inline-flex items-center text-emerald-600 hover:text-emerald-700 font-semibold">
                Lihat Semua Event
                <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($events as $event)
            <a href="{{ route('event.show', $event) }}" class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all group">
                <div class="relative h-48 overflow-hidden bg-gray-50">
                    <img src="{{ $event->poster ?? 'https://picsum.photos/seed/event'.$event->id.'/600/400' }}" alt="{{ $event->nama }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                    <span class="absolute top-3 left-3 bg-emerald-600 text-white text-xs font-medium px-3 py-1 rounded-full">Akan Datang</span>
                </div>
                <div class="p-5">
                    <h3 class="font-bold text-gray-800 mb-2 group-hover:text-emerald-600 transition-colors">{{ $event->nama }}</h3>
                    <div class="flex items-center gap-3 text-sm text-gray-500 mb-3">
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            {{ $event->tanggal_range }}
                        </span>
                    </div>
                    <p class="text-sm text-gray-500 line-clamp-2">{{ $event->deskripsi }}</p>
                </div>
            </a>
            @empty
            <div class="col-span-full text-center py-12 bg-white rounded-2xl shadow-sm border border-gray-100">
                <p class="text-gray-500">Belum ada event mendatang.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-12">
            <div>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-2">Produk Unggulan</h2>
                <p class="text-gray-600">Pilihan produk berkualitas dari pelaku UMKM Medokan Ayu</p>
            </div>
            <a href="{{ route('katalog') }}" class="mt-4 md:mt-0 inline-flex items-center text-emerald-600 hover:text-emerald-700 font-semibold">
                Lihat Semua Produk
                <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($produks as $produk)
            <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all group flex flex-col">
                <div class="relative h-48 overflow-hidden bg-gray-50 flex-shrink-0">
                    <img src="{{ $produk->foto ? Storage::url($produk->foto) : 'https://picsum.photos/seed/produk'.$produk->id.'/400/300' }}" alt="{{ $produk->nama }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                    <span class="absolute top-3 left-3 bg-emerald-600 text-white text-xs font-medium px-3 py-1 rounded-full">
                        {{ $produk->kategori }}
                    </span>
                </div>
                <div class="p-5 flex-1 flex flex-col">
                    <h3 class="font-bold text-gray-800 mb-1 group-hover:text-emerald-600 transition-colors line-clamp-1" title="{{ $produk->nama }}">{{ $produk->nama }}</h3>
                    <p class="text-sm text-gray-500 mb-3 line-clamp-1 items-center flex gap-1">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        {{ $produk->user->nama_toko ?? 'Toko Tidak Diketahui' }}
                    </p>
                    <div class="flex items-center justify-between mt-auto">
                        <span class="text-lg font-bold text-emerald-600">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-1 sm:col-span-2 lg:col-span-4 text-center py-12 bg-white rounded-2xl shadow-sm border border-gray-100">
                <p class="text-gray-500">Belum ada produk unggulan terbaru.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<section class="py-16 bg-emerald-600">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Bergabung dengan Komunitas Kami</h2>
        <p class="text-emerald-100 text-lg mb-8 max-w-2xl mx-auto">Jadilah bagian dari keluarga besar UMKM Medokan Ayu dan mulai kembangkan bisnis Anda bersama kami</p>
        <a href="{{ route('login') }}" class="inline-flex items-center bg-white text-emerald-700 px-8 py-4 rounded-xl font-semibold hover:bg-emerald-50 transition-all shadow-lg">
            Daftar Sekarang
        </a>
    </div>
</section>
@endsection
