@extends('layouts.app')

@section('title', 'Dashboard Pedagang - UMKM Medokan Ayu')

@section('content')

<div class="mb-8">
    <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Dashboard</h1>
    <p class="text-gray-600">Selamat datang, {{ $user->name }} - {{ $user->nama_toko ?? 'UMKM' }}</p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-8">
    <div class="bg-white rounded-2xl p-6 shadow-md hover:shadow-lg transition-shadow border border-gray-100">
        <div class="flex items-center justify-between mb-4">
            <div class="w-14 h-14 bg-amber-100 rounded-xl flex items-center justify-center shadow-sm">
                <svg class="w-7 h-7 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
        </div>
        <h3 class="text-3xl font-bold text-gray-800 mb-1">{{ $totalProduk }}</h3>
        <p class="text-sm text-gray-600 font-medium">Produk Aktif</p>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-md hover:shadow-lg transition-shadow border border-gray-100">
        <div class="flex items-center justify-between mb-4">
            <div class="w-14 h-14 bg-emerald-100 rounded-xl flex items-center justify-center shadow-sm">
                <svg class="w-7 h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
        </div>
        <h3 class="text-3xl font-bold text-gray-800 mb-1">{{ $totalSewa }}</h3>
        <p class="text-sm text-gray-600 font-medium">Total Pemesanan Stand</p>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-md hover:shadow-lg transition-shadow border border-gray-100">
        <div class="flex items-center justify-between mb-4">
            <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center shadow-sm">
                <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
        <h3 class="text-2xl font-bold text-gray-800 mb-1" title="Rp {{ number_format($pinjamanPending, 0, ',', '.') }}">
            Rp {{ number_format($pinjamanPending, 0, ',', '.') }}
        </h3>
        <p class="text-sm text-gray-600 font-medium">Pinjaman Pending</p>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-md hover:shadow-lg transition-shadow border border-gray-100">
        <div class="flex items-center justify-between mb-4">
            <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center shadow-sm">
                <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
        </div>
        <h3 class="text-3xl font-bold text-gray-800 mb-1">{{ $sewaAktif ? $sewaAktif->stand->nomor : '-' }}</h3>
        <p class="text-sm text-gray-600 font-medium">Stand Aktif</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl shadow-md overflow-hidden border border-gray-100">
        <div class="p-6 border-b border-gray-100">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-bold text-gray-800">Status Sewa Stand</h3>
                <a href="{{ route('pedagang.sewa-stand') }}" class="text-sm text-emerald-600 hover:text-emerald-700 font-bold">Detail</a>
            </div>
        </div>
        <div class="p-6">
            @if($sewaAktif)
            <div class="bg-gradient-to-r from-emerald-500 to-emerald-600 rounded-xl p-6 text-white mb-6 shadow-lg shadow-emerald-200">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-emerald-100 text-sm font-medium">Stand Anda di Event {{ $sewaAktif->stand->event->nama }}</span>
                    <span class="px-3 py-1 bg-white border border-emerald-400 text-emerald-700 rounded-full text-xs font-bold">Aktif</span>
                </div>
                <h3 class="text-3xl md:text-4xl font-black">{{ $sewaAktif->stand->nomor }}</h3>
                <p class="text-emerald-100 mt-2 text-sm">{{ $sewaAktif->stand->event->lokasi }}</p>
            </div>
            
            <div class="space-y-4">
                <div class="flex justify-between items-center py-2 border-b border-gray-50">
                    <span class="text-gray-500 text-sm">Periode Sewa</span>
                    <span class="font-semibold text-gray-800 text-sm text-right">{{ $sewaAktif->stand->event->tanggal_range }}</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-gray-50">
                    <span class="text-gray-500 text-sm">Biaya Stand</span>
                    <span class="font-bold text-emerald-600">Rp {{ number_format($sewaAktif->jumlah_bayar, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-gray-50">
                    <span class="text-gray-500 text-sm">Penyelenggara</span>
                    <span class="font-semibold text-gray-800 text-sm text-right">{{ $sewaAktif->stand->event->penyelenggara }}</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-gray-50">
                    <span class="text-gray-500 text-sm">Status Pembayaran</span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">Lunas</span>
                </div>
            </div>
            @else
            <div class="text-center py-10">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Belum Memiliki Stand</h3>
                <p class="text-gray-500 mb-6 text-sm">Anda belum menyewa stand aktif saat ini. Jelajahi event untuk menyewa stand.</p>
                <a href="{{ route('pedagang.sewa-stand') }}" class="inline-flex py-2.5 px-5 rounded-xl bg-emerald-600 text-white font-semibold hover:bg-emerald-700 transition-colors shadow-lg">Pesan Stand Sekarang</a>
            </div>
            @endif
        </div>
    </div>
    
    <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-800">Aktivitas Terakhir</h3>
        </div>
        <div class="p-6">
            @if($riwayat->isNotEmpty())
            <div class="space-y-6">
                @foreach($riwayat as $item)
                @php
                    $colors = match($item['icon']) {
                        'stand' => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-600', 'svg' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
                        'produk' => ['bg' => 'bg-amber-100', 'text' => 'text-amber-600', 'svg' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
                        'pinjaman' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-600', 'svg' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                        default => ['bg' => 'bg-gray-100', 'text' => 'text-gray-600', 'svg' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                    };
                @endphp
                <div class="flex">
                    <div class="flex flex-col items-center mr-4">
                        <div class="w-10 h-10 {{ $colors['bg'] }} rounded-full flex items-center justify-center {{ $colors['text'] }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $colors['svg'] }}"/>
                            </svg>
                        </div>
                        @if(!$loop->last)
                        <div class="w-px h-full bg-gray-200 my-2"></div>
                        @endif
                    </div>
                    <div class="pb-2">
                        <p class="text-sm font-bold text-gray-800">{{ $item['label'] }}</p>
                        <p class="text-sm text-gray-500 mt-1">{{ $item['deskripsi'] }}</p>
                        <p class="text-xs font-medium {{ $colors['text'] }} mt-2">
                            {{ \Carbon\Carbon::parse($item['waktu'])->format('d M Y') }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-10">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <p class="text-sm font-bold text-gray-800 mb-1">Belum Ada Aktivitas</p>
                <p class="text-sm text-gray-500">Mulai dengan mendaftar event atau menambah produk.</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
