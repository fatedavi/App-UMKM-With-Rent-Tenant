@extends('layouts.app')

@section('title', 'Stand Saya - UMKM Medokan Ayu')

@section('content')

<div class="mb-8">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Stand Saya</h1>
            <p class="text-gray-600 mt-1">Informasi stand yang Anda miliki dan posisinya di event</p>
        </div>
        <a href="{{ route('pedagang.sewa-stand') }}"
            class="inline-flex items-center gap-2 bg-emerald-600 text-white px-5 py-2.5 rounded-xl font-semibold hover:bg-emerald-700 transition-all shadow-lg shadow-emerald-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            Pesan Stand Baru
        </a>
    </div>
</div>

@if(session('success'))
<div class="mb-4 p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-700 flex items-center gap-3">
    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    {{ session('success') }}
</div>
@endif
@if(session('error'))
<div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-xl text-red-700 flex items-center gap-3">
    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    {{ session('error') }}
</div>
@endif

@php
$totalStand = $sewaStands->count();
$totalLunas = $sewaStands->where('status_pembayaran', 'lunas')->count();
$totalPending = $sewaStands->where('status_pembayaran', 'menunggu_konfirmasi')->count();
@endphp

{{-- Summary --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
    <div class="bg-white rounded-2xl p-5 shadow-md border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-400 font-black uppercase tracking-widest">Total Stand</p>
                <p class="text-3xl font-black text-gray-800 mt-1">{{ $totalStand }}</p>
            </div>
            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-100">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-2xl p-5 shadow-md border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-400 font-black uppercase tracking-widest">Aktif / Lunas</p>
                <p class="text-3xl font-black text-emerald-600 mt-1">{{ $totalLunas }}</p>
            </div>
            <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-lg shadow-emerald-100">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-2xl p-5 shadow-md border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-400 font-black uppercase tracking-widest">Menunggu Verifikasi</p>
                <p class="text-3xl font-black text-amber-600 mt-1">{{ $totalPending }}</p>
            </div>
            <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-amber-600 rounded-xl flex items-center justify-center shadow-lg shadow-amber-100">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>
</div>

{{-- Daftar Stand --}}
@forelse($sewaStands as $sewa)
@php
$event = $sewa->event;
$stand = $sewa->stand;
$sisi = $stand->sisi;
$sisiLabel = $sisi === 'kiri' ? 'Kiri' : 'Kanan';

$allStands = $event->stands->sortBy('urutan');
$leftStands = $allStands->where('sisi', 'kiri');
$rightStands = $allStands->where('sisi', 'kanan');
@endphp

<div class="bg-white rounded-2xl shadow-md overflow-hidden mb-6 border border-gray-100">
    {{-- Header --}}
    <div class="p-6 border-b border-gray-100">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-2xl flex items-center justify-center text-2xl font-black
                    {{ $sewa->status_pembayaran === 'lunas' ? 'bg-emerald-100 text-emerald-700' : ($sewa->status_pembayaran === 'menunggu_konfirmasi' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                    {{ $stand->nomor }}
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-800">{{ $event->nama }}</h3>
                    <p class="text-sm text-gray-500 flex items-center gap-1.5 mt-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        {{ $event->tanggal_range }}
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                @if($sewa->status_pembayaran === 'lunas')
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>Lunas
                </span>
                @elseif($sewa->status_pembayaran === 'menunggu_konfirmasi')
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                    <span class="w-1.5 h-1.5 bg-amber-500 rounded-full animate-pulse"></span>Menunggu Konfirmasi
                </span>
                @else
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                    <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>Ditolak
                </span>
                @endif
            </div>
        </div>
    </div>

    <div class="p-6 grid grid-cols-1 lg:grid-cols-5 gap-6">
        {{-- Detail Info --}}
        <div class="lg:col-span-2 space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div class="p-4 bg-gray-50 rounded-xl">
                    <p class="text-xs text-gray-400 font-semibold uppercase tracking-wide mb-1">Sisi Stand</p>
                    <p class="font-bold text-gray-800 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full {{ $sisi === 'kiri' ? 'bg-blue-400' : 'bg-orange-400' }}"></span>
                        Sisi {{ $sisiLabel }}
                    </p>
                </div>
                <div class="p-4 bg-gray-50 rounded-xl">
                    <p class="text-xs text-gray-400 font-semibold uppercase tracking-wide mb-1">Nomor Stand</p>
                    <p class="font-bold text-gray-800 text-lg">{{ $stand->nomor }}</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-xl">
                    <p class="text-xs text-gray-400 font-semibold uppercase tracking-wide mb-1">Tanggal Pesan</p>
                    <p class="font-semibold text-gray-700">{{ $sewa->tanggal_pesan->format('d M Y') }}</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-xl">
                    <p class="text-xs text-gray-400 font-semibold uppercase tracking-wide mb-1">Jumlah Bayar</p>
                    <p class="font-bold text-emerald-600">Rp {{ number_format($sewa->jumlah_bayar, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="p-4 bg-gray-50 rounded-xl">
                <p class="text-xs text-gray-400 font-semibold uppercase tracking-wide mb-2">Lokasi Event</p>
                <div class="flex items-start gap-2">
                    <svg class="w-4 h-4 text-gray-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <div>
                        <p class="font-semibold text-gray-800">{{ $event->lokasi }}</p>
                        @if($event->alamat)
                        <p class="text-sm text-gray-500 mt-0.5">{{ $event->alamat }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Mini Denah --}}
        <div class="lg:col-span-3">
            <div class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                <p class="text-xs text-gray-400 font-semibold uppercase tracking-wide mb-3">Posisi Stand di Denah</p>
                <div class="flex gap-4 sm:gap-6 justify-center items-start py-6 overflow-x-auto">
                    @if($event->hasCustomLayout())
                        @include('layouts.partials.grid-denah', ['event' => $event, 'mode' => 'merchant', 'showEmptyCells' => false, 'selectedStandId' => $stand->id])
                    @else
                        {{-- Kiri --}}
                        <div class="flex flex-col gap-2 items-center">
                            <p class="text-[8px] font-black text-gray-400 uppercase tracking-widest mb-1">Kiri</p>
                            @foreach($leftStands as $s)
                            @php $isYours = $s->id === $stand->id; @endphp
                            <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-xl flex flex-col items-center justify-center text-xs font-bold transition-all border-2
                                {{ $isYours ? 'bg-emerald-500 text-white border-emerald-600 scale-110 shadow-lg shadow-emerald-200 ring-2 ring-emerald-300' : ($s->status === 'terisi' ? 'bg-emerald-100 text-emerald-600 border-emerald-300 opacity-60' : ($s->status === 'kosong' ? 'bg-gray-100 text-gray-400 border-gray-200' : 'bg-amber-100 text-amber-600 border-amber-300 opacity-60')) }}">
                                <span>{{ $s->nomor }}</span>
                                @if($isYours)
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                @endif
                            </div>
                            @endforeach
                            @if($leftStands->count() === 0)
                            <div class="w-14 h-14 border-2 border-dashed border-gray-200 rounded-xl"></div>
                            @endif
                        </div>

                        {{-- Jalan --}}
                        <div class="w-10 sm:w-14 self-stretch bg-gray-200 rounded-full border-x-2 border-dashed border-gray-300 flex items-center justify-center">
                            <span class="rotate-90 text-[7px] font-black text-gray-400 whitespace-nowrap tracking-widest">{{ $event->nama_jalan ?? 'JALAN' }}</span>
                        </div>

                        {{-- Kanan --}}
                        <div class="flex flex-col gap-2 items-center">
                            <p class="text-[8px] font-black text-gray-400 uppercase tracking-widest mb-1">Kanan</p>
                            @foreach($rightStands as $s)
                            @php $isYours = $s->id === $stand->id; @endphp
                            <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-xl flex flex-col items-center justify-center text-xs font-bold transition-all border-2
                                {{ $isYours ? 'bg-emerald-500 text-white border-emerald-600 scale-110 shadow-lg shadow-emerald-200 ring-2 ring-emerald-300' : ($s->status === 'terisi' ? 'bg-emerald-100 text-emerald-600 border-emerald-300 opacity-60' : ($s->status === 'kosong' ? 'bg-gray-100 text-gray-400 border-gray-200' : 'bg-amber-100 text-amber-600 border-amber-300 opacity-60')) }}">
                                <span>{{ $s->nomor }}</span>
                                @if($isYours)
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                @endif
                            </div>
                            @endforeach
                            @if($rightStands->count() === 0)
                            <div class="w-14 h-14 border-2 border-dashed border-gray-200 rounded-xl"></div>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- Legenda --}}
                <div class="flex flex-wrap items-center gap-4 pt-3 border-t border-gray-200 mt-4">
                    <div class="flex items-center gap-1.5">
                        <div class="w-3 h-3 bg-emerald-500 border-2 border-emerald-600 rounded ring-1 ring-emerald-300"></div>
                        <span class="text-[10px] text-gray-500 font-medium">Stand Saya</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <div class="w-3 h-3 bg-emerald-100 border-2 border-emerald-300 rounded"></div>
                        <span class="text-[10px] text-gray-500 font-medium">Terisi</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <div class="w-3 h-3 bg-gray-100 border-2 border-gray-200 rounded"></div>
                        <span class="text-[10px] text-gray-500 font-medium">Kosong</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@empty
<div class="bg-white rounded-2xl shadow-md border border-gray-100 p-12 text-center">
    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-5">
        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
        </svg>
    </div>
    <h3 class="text-xl font-bold text-gray-800 mb-2">Belum Memiliki Stand</h3>
    <p class="text-gray-500 mb-6 max-w-md mx-auto">Anda belum memiliki stand. Silakan pesan stand terlebih dahulu melalui halaman Sewa Stand.</p>
    <a href="{{ route('pedagang.sewa-stand') }}"
        class="inline-flex items-center gap-2 bg-emerald-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-emerald-700 transition-all shadow-lg shadow-emerald-200">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
        </svg>
        Pesan Stand Sekarang
    </a>
</div>
@endforelse

@endsection
