@extends('layouts.app')

@section('title', 'Manajemen Sewa Stand - UMKM Medokan Ayu')

@section('content')

@php
$allStands    = $events->flatMap(fn($e) => $e->stands);
$totalStands  = $allStands->count();
$totalTerisi  = $allStands->where('status', 'terisi')->count();
$totalKosong  = $allStands->where('status', 'kosong')->count();
$totalDipesan = $allStands->where('status', 'dipesan')->count();

// Format events data for JS
$eventsForJs = $events->map(function($event) {
    return [
        'id'            => $event->id,
        'nama'          => $event->nama,
        'nama_jalan'    => $event->nama_jalan,
        'alamat'        => $event->alamat,
        'tanggal'       => $event->tanggal_range,
        'penyelenggara' => $event->penyelenggara,
        'harga_stand'   => $event->harga_stand,
        'layout_config' => $event->layout_config,
        'stands'        => $event->stands->sortBy('urutan')->map(fn($s) => [
            'id'      => $s->id,
            'nomor'   => $s->nomor,
            'status'  => ucfirst($s->status),
            'sisi'    => $s->sisi,
            'urutan'  => $s->urutan,
            'penyewa' => $s->sewaStands->where('status_pembayaran', 'lunas')->last()?->user?->nama_toko ?? '-',
        ])->values(),
    ];
});
@endphp

<div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Manajemen Sewa Stand</h1>
        <p class="text-gray-600 mt-1">Kelola event dan stand untuk pedagang UMKM</p>
    </div>
    <!-- <button onclick="document.getElementById('modal-tambah-event').classList.remove('hidden')"
        class="inline-flex items-center gap-2 bg-emerald-600 text-white px-5 py-2.5 rounded-xl font-semibold hover:bg-emerald-700 transition-all shadow-lg shadow-emerald-200 hover:shadow-xl hover:-translate-y-0.5">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
        </svg>
        Tambah Event
    </button> -->
</div>

{{-- Flash --}}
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

{{-- Summary Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-2xl p-4 md:p-5 shadow-md hover:shadow-lg transition-all border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[10px] md:text-xs text-gray-400 font-black uppercase tracking-widest">Total Stand</p>
                <p class="text-xl md:text-3xl font-black text-gray-800 mt-1">{{ $totalStands }}</p>
            </div>
            <div class="w-10 h-10 md:w-14 md:h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-100 shrink-0">
                <svg class="w-5 h-5 md:w-7 md:h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/>
                </svg>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-2xl p-4 md:p-5 shadow-md hover:shadow-lg transition-all border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[10px] md:text-xs text-gray-400 font-black uppercase tracking-widest">Terisi</p>
                <p class="text-xl md:text-3xl font-black text-emerald-600 mt-1">{{ $totalTerisi }}</p>
            </div>
            <div class="w-10 h-10 md:w-14 md:h-14 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-lg shadow-emerald-100 shrink-0">
                <svg class="w-5 h-5 md:w-7 md:h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-2xl p-4 md:p-5 shadow-md hover:shadow-lg transition-all border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[10px] md:text-xs text-gray-400 font-black uppercase tracking-widest">Kosong</p>
                <p class="text-xl md:text-3xl font-black text-gray-600 mt-1">{{ $totalKosong }}</p>
            </div>
            <div class="w-10 h-10 md:w-14 md:h-14 bg-gradient-to-br from-gray-400 to-gray-500 rounded-xl flex items-center justify-center shadow-lg shadow-gray-100 shrink-0">
                <svg class="w-5 h-5 md:w-7 md:h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                </svg>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-2xl p-4 md:p-5 shadow-md hover:shadow-lg transition-all border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[10px] md:text-xs text-gray-400 font-black uppercase tracking-widest">Dipesan</p>
                <p class="text-xl md:text-3xl font-black text-amber-600 mt-1">{{ $totalDipesan }}</p>
            </div>
            <div class="w-10 h-10 md:w-14 md:h-14 bg-gradient-to-br from-amber-500 to-amber-600 rounded-xl flex items-center justify-center shadow-lg shadow-amber-100 shrink-0">
                <svg class="w-5 h-5 md:w-7 md:h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>
</div>

{{-- Denah Stand per Event --}}
<div class="bg-white rounded-2xl shadow-md overflow-hidden mb-8">
    <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
        <div>
            <h3 class="text-lg font-bold text-gray-800">Denah Stand per Event</h3>
            <p class="text-sm text-gray-500 mt-1">Klik tab event untuk melihat denah stand</p>
        </div>
        <button onclick="openTambahStandModal()" class="inline-flex items-center gap-2 bg-white border-2 border-emerald-500 text-emerald-600 px-4 py-2 rounded-xl font-semibold hover:bg-emerald-50 transition-colors shadow-sm text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            Tambah Stand
        </button>
    </div>

    <div class="border-b border-gray-100 overflow-x-auto scrollbar-thin">
        <div class="flex min-w-max" id="event-tabs">
            @foreach($events as $idx => $event)
            @php
                $terisi  = $event->stands->where('status', 'terisi')->count();
                $kosong  = $event->stands->where('status', 'kosong')->count();
                $total   = $event->stands->count();
            @endphp
            <button
                id="tab-event-{{ $event->id }}"
                onclick="selectEvent({{ $event->id }})"
                class="event-tab px-6 py-4 text-left border-b-2 transition-all duration-200 min-w-[220px] group border-transparent hover:bg-gray-50">
                <p class="font-semibold text-sm text-gray-700 group-hover:text-emerald-600 event-tab-name truncate">{{ $event->nama }}</p>
                <div class="flex items-center gap-3 mt-1">
                    <span class="text-xs text-gray-400">{{ $total }} stand</span>
                    <span class="flex items-center gap-1 text-xs text-gray-400">
                        <span class="w-2 h-2 bg-emerald-400 rounded-full"></span>{{ $terisi }}
                    </span>
                    <span class="flex items-center gap-1 text-xs text-gray-400">
                        <span class="w-2 h-2 bg-gray-400 rounded-full"></span>{{ $kosong }}
                    </span>
                </div>
            </button>
            @endforeach
        </div>
    </div>

    <div class="p-6">
        <div id="denah-placeholder" class="py-12 text-center">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <p class="text-sm font-medium text-gray-700">Belum ada event dipilih</p>
            <p class="text-xs text-gray-400 mt-1">Klik salah satu tab event di atas untuk mengelola stand</p>
        </div>

        <div id="denah-container" class="hidden">
            <div id="event-info" class="mb-6 p-5 bg-gradient-to-r from-gray-50 to-white rounded-xl border border-gray-200 grid grid-cols-1 md:grid-cols-3 gap-4"></div>

            <div class="flex flex-wrap items-center justify-between gap-4 mb-6 pb-4 border-b border-gray-100">
                <div class="flex flex-wrap items-center gap-4 sm:gap-6">
                    <span class="text-xs font-medium text-gray-500 uppercase tracking-wide">Legenda:</span>
                    <div class="flex items-center gap-2">
                        <div class="w-5 h-5 bg-emerald-100 border-2 border-emerald-300 rounded flex items-center justify-center">
                            <svg class="w-3 h-3 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <span class="text-sm text-gray-600">Terisi</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-5 h-5 bg-gray-100 border-2 border-gray-300 rounded"></div>
                        <span class="text-sm text-gray-600">Kosong</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-5 h-5 bg-amber-100 border-2 border-amber-300 rounded"></div>
                        <span class="text-sm text-gray-600">Dipesan</span>
                    </div>
                </div>
                <a id="btn-atur-layout" href="#" 
                    class="inline-flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-xl font-semibold hover:bg-blue-700 transition-all shadow-sm text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"/>
                    </svg>
                    Atur Layout Denah
                </a>
            </div>

            <div id="denah-grid" class="grid grid-cols-4 sm:grid-cols-6 md:grid-cols-8 lg:grid-cols-10 gap-2"></div>
        </div>
    </div>
</div>

{{-- Riwayat & Konfirmasi --}}
<div class="bg-white rounded-2xl shadow-md overflow-hidden">
    <div class="p-6 border-b border-gray-100">
        <h3 class="text-lg font-bold text-gray-800">Riwayat & Konfirmasi Pemesanan</h3>
        <p class="text-sm text-gray-500 mt-1">Daftar pemesanan stand yang masuk</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[800px]">
            <thead class="bg-gray-50/80">
                <tr>
                    <th class="px-5 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Pedagang</th>
                    <th class="px-5 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Stand</th>
                    <th class="px-5 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Event</th>
                    <th class="px-5 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Tanggal Pesan</th>
                    <th class="px-5 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Jumlah</th>
                    <th class="px-5 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                    <th class="px-5 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($riwayat as $r)
                <tr class="hover:bg-emerald-50/30 transition-colors">
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-gradient-to-br from-emerald-100 to-emerald-200 rounded-full flex items-center justify-center text-emerald-700 font-semibold text-sm">
                                {{ substr($r->user->name, 0, 1) }}
                            </div>
                            <span class="font-medium text-gray-800">{{ $r->user->nama_toko ?? $r->user->name }}</span>
                        </div>
                    </td>
                    <td class="px-5 py-4">
                        <span class="inline-flex items-center justify-center px-3 py-1.5 bg-gray-100 text-gray-700 rounded-lg text-sm font-bold">
                            {{ $r->stand->nomor }}
                        </span>
                    </td>
                    <td class="px-5 py-4">
                        <span class="text-sm text-gray-600 line-clamp-1 max-w-[180px]" title="{{ $r->event->nama }}">{{ $r->event->nama }}</span>
                    </td>
                    <td class="px-5 py-4">
                        <span class="text-sm text-gray-600">{{ $r->tanggal_pesan->format('d M Y') }}</span>
                    </td>
                    <td class="px-5 py-4">
                        <span class="text-sm font-semibold text-emerald-600">Rp {{ number_format($r->jumlah_bayar, 0, ',', '.') }}</span>
                    </td>
                    <td class="px-5 py-4">
                        @if($r->status_pembayaran === 'lunas')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>Lunas
                            </span>
                        @elseif($r->status_pembayaran === 'menunggu_konfirmasi')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                                <span class="w-1.5 h-1.5 bg-amber-500 rounded-full animate-pulse"></span>Menunggu Konfirmasi
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>Ditolak
                            </span>
                        @endif
                    </td>
                    <td class="px-5 py-4">
                        @if($r->status_pembayaran === 'menunggu_konfirmasi')
                        @php
                            $konfirmasiUrl = route('admin.stand.konfirmasi', $r->id);
                            $tolakUrl      = route('admin.stand.tolak', $r->id);
                            $fotoBukti     = $r->bukti_bayar ? Storage::url($r->bukti_bayar) : null;
                        @endphp
                        <button type="button" 
                            onclick="openReviewPemesanan('{{ $r->user->nama_toko ?? $r->user->name }}', '{{ $r->stand->nomor }}', '{{ $r->event->nama }}', {{ $r->jumlah_bayar }}, '{{ $fotoBukti }}', '{{ $konfirmasiUrl }}', '{{ $tolakUrl }}')"
                            class="px-4 py-2 bg-blue-50 text-blue-600 text-xs rounded-lg hover:bg-blue-100 font-semibold flex items-center gap-1.5 transition-all">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            Tinjau & Proses
                        </button>
                        @else
                        <span class="text-gray-300 text-xs">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-5 py-12 text-center text-gray-400">Belum ada riwayat sewa stand.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Tambah Event --}}
<div id="modal-tambah-event" class="hidden fixed inset-0 z-50 overflow-y-auto">
    <div class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm" aria-hidden="true" onclick="document.getElementById('modal-tambah-event').classList.add('hidden')"></div>
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20">
        <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full animate-modal">
            <div class="absolute top-0 right-0 pt-4 pr-4">
                <button onclick="document.getElementById('modal-tambah-event').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="p-6 pb-0">
                <h3 class="text-xl font-bold text-gray-800 mb-2">Tambah Event & Stand</h3>
                <p class="text-sm text-gray-500">Setiap event memiliki satu lokasi. Setelah event dibuat, Anda bisa menambahkan stand di dalamnya.</p>
            </div>
            <form action="{{ route('admin.event.store') }}" method="POST" class="p-6 space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Event / Acara <span class="text-red-500">*</span></label>
                    <input type="text" name="nama" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all" placeholder="Contoh: Bazar Ramadan Medokan Ayu 2025" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Lokasi / Nama Tempat <span class="text-red-500">*</span></label>
                    <input type="text" name="lokasi" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all" placeholder="Nama gedung/tempat" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat / Lokasi Lengkap</label>
                    <input type="text" name="alamat" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all" placeholder="Alamat lengkap lokasi event">
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Mulai <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_mulai" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Selesai <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_selesai" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all" required>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Penyelenggara</label>
                        <input type="text" name="penyelenggara" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all" placeholder="Nama penyelenggara">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                        <select name="status" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all">
                            <option value="akan_datang">Akan Datang</option>
                            <option value="berlangsung">Berlangsung</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Harga Sewa per Stand</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 font-medium">Rp</span>
                            <input type="number" name="harga_stand" value="0" min="0" class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all" placeholder="500000">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi</label>
                        <input type="text" name="deskripsi" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all" placeholder="Deskripsi singkat">
                    </div>
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" onclick="document.getElementById('modal-tambah-event').classList.add('hidden')" class="px-5 py-2.5 border border-gray-300 rounded-xl text-gray-700 font-semibold hover:bg-gray-50 transition-all">Batal</button>
                    <button type="submit" class="px-6 py-2.5 bg-emerald-600 text-white rounded-xl font-semibold hover:bg-emerald-700 transition-all shadow-lg shadow-emerald-200">Simpan Event</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Tambah Stand --}}
<div id="modal-tambah-stand" class="hidden fixed inset-0 z-50 overflow-y-auto">
    <div class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm" aria-hidden="true" onclick="document.getElementById('modal-tambah-stand').classList.add('hidden')"></div>
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20">
        <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full animate-modal">
            <div class="absolute top-0 right-0 pt-4 pr-4">
                <button onclick="document.getElementById('modal-tambah-stand').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="p-6 pb-0">
                <h3 class="text-xl font-bold text-gray-800 mb-2">Tambah Denah Stand</h3>
                <p class="text-sm text-gray-500">Stand akan ditambahkan ke event <span id="ts-event-nama" class="font-bold text-emerald-600"></span>.</p>
            </div>
            <form action="{{ route('admin.stand.store') }}" method="POST" class="p-6 space-y-5">
                @csrf
                <input type="hidden" name="event_id" id="ts-event-id" required>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor / Kode Stand <span class="text-red-500">*</span></label>
                    <input type="text" name="nomor" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all uppercase" placeholder="Contoh: A-01" required>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Sisi Denah <span class="text-red-500">*</span></label>
                        <select name="sisi" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all">
                            <option value="kiri">Kiri</option>
                            <option value="kanan">Kanan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Urutan Tampil <span class="text-red-500">*</span></label>
                        <input type="number" name="urutan" value="0" min="0" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all" required>
                    </div>
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" onclick="document.getElementById('modal-tambah-stand').classList.add('hidden')" class="px-5 py-2.5 border border-gray-300 rounded-xl text-gray-700 font-semibold hover:bg-gray-50 transition-all">Batal</button>
                    <button type="submit" class="px-6 py-2.5 bg-emerald-600 text-white rounded-xl font-semibold hover:bg-emerald-700 transition-all shadow-lg shadow-emerald-200">Tambah Stand</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Detail Stand --}}
<div id="modal-detail-stand" class="hidden fixed inset-0 z-50 overflow-y-auto">
    <div class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm" aria-hidden="true" onclick="document.getElementById('modal-detail-stand').classList.add('hidden')"></div>
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20">
        <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full animate-modal">
            <div class="absolute top-0 right-0 pt-4 pr-4">
                <button onclick="document.getElementById('modal-detail-stand').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="p-6">
                <div id="detail-stand-badge" class="inline-flex items-center justify-center px-6 py-3 rounded-xl text-2xl font-bold mb-5"></div>
                <div class="space-y-1">
                    <div class="flex justify-between items-start py-3 border-b border-gray-100">
                        <span class="text-gray-500">Acara</span>
                        <span class="font-medium text-gray-800 text-right max-w-[200px]" id="detail-acara"></span>
                    </div>
                    <div class="flex justify-between items-start py-3 border-b border-gray-100">
                        <span class="text-gray-500">Lokasi</span>
                        <span class="text-gray-800 text-right max-w-[200px] text-sm" id="detail-alamat"></span>
                    </div>
                    <div class="flex justify-between items-center py-3 border-b border-gray-100">
                        <span class="text-gray-500">Tanggal</span>
                        <span class="text-gray-800" id="detail-tanggal"></span>
                    </div>
                    <div class="flex justify-between items-center py-3 border-b border-gray-100">
                        <span class="text-gray-500">Penyelenggara</span>
                        <span class="text-gray-800 text-right text-sm" id="detail-penyelenggara"></span>
                    </div>
                    <div class="flex justify-between items-center py-3 border-b border-gray-100">
                        <span class="text-gray-500">Harga Sewa</span>
                        <span class="font-bold text-emerald-600" id="detail-harga"></span>
                    </div>
                    <div class="flex justify-between items-center py-3 border-b border-gray-100">
                        <span class="text-gray-500">Status</span>
                        <span id="detail-status"></span>
                    </div>
                    <div class="flex justify-between items-center py-3" id="detail-penyewa-row">
                        <span class="text-gray-500">Penyewa</span>
                        <span class="font-semibold text-gray-800" id="detail-penyewa"></span>
                    </div>
                </div>
                <!-- Action Delete Stand if Kosong -->
                <div id="wrapper-hapus-stand" class="mt-6 pt-4 border-t border-gray-100 hidden">
                    <form id="form-hapus-stand" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus stand ini secara permanen?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full px-4 py-2.5 bg-red-50 text-red-600 border border-red-200 hover:bg-red-100 rounded-xl font-semibold transition-all flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            Hapus Stand Ini
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Review Pemesanan Stand & Bukti Pembayaran --}}
<div id="modal-review-pemesanan" class="hidden fixed inset-0 z-[60] overflow-y-auto">
    <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm" aria-hidden="true" onclick="document.getElementById('modal-review-pemesanan').classList.add('hidden')"></div>
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20">
        <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full animate-modal">
            <div class="absolute top-0 right-0 pt-4 pr-4">
                <button onclick="document.getElementById('modal-review-pemesanan').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            
            <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                <h3 class="text-xl font-bold text-gray-800">Tinjau Pembayaran Stand</h3>
                <p class="text-sm text-gray-500 mt-1">Periksa bukti pembayaran sebelum menyetujui penyewaan ini.</p>
            </div>

            <div class="p-6">
                <!-- Rincian -->
                <div class="grid grid-cols-2 gap-4 mb-6 bg-gray-50 p-4 rounded-xl border border-gray-100">
                    <div>
                        <p class="text-xs text-gray-500 font-medium">Pedagang</p>
                        <p class="font-bold text-gray-800" id="rv-pedagang"></p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-medium">Stand</p>
                        <p class="font-bold text-emerald-600" id="rv-stand"></p>
                    </div>
                    <div class="col-span-2 border-t border-gray-200 mt-2 pt-2">
                        <p class="text-xs text-gray-500 font-medium">Event</p>
                        <p class="font-semibold text-gray-800" id="rv-event"></p>
                    </div>
                    <div class="col-span-2 border-t border-gray-200 mt-2 pt-2">
                        <p class="text-xs text-gray-500 font-medium">Jumlah Tagihan</p>
                        <p class="font-bold text-emerald-600 text-lg" id="rv-jumlah"></p>
                    </div>
                </div>

                <!-- Bukti Pembayaran -->
                <div>
                    <h4 class="text-sm font-bold text-gray-700 mb-3">Bukti Pembayaran:</h4>
                    <div id="rv-bukti-container" class="border-2 border-dashed border-gray-200 rounded-xl bg-gray-50 overflow-hidden flex items-center justify-center min-h-[200px] mb-6">
                        <!-- Image or default text will be injected here -->
                    </div>
                </div>

                <!-- Formulir Aksi -->
                <div class="flex gap-3 mt-6">
                    <form id="form-review-tolak" method="POST" class="flex-1" onsubmit="return confirm('Yakin ingin TOLAK pesanan ini?')">
                        @csrf
                        <button type="submit" class="w-full px-4 py-3 bg-white border-2 border-red-200 text-red-600 font-bold rounded-xl hover:bg-red-50 hover:border-red-300 transition-all">
                            Tolak
                        </button>
                    </form>
                    
                    <form id="form-review-konfirmasi" method="POST" class="flex-[2]" onsubmit="return confirm('Yakin ingin KONFIRMASI (Setujui) pesanan ini?')">
                        @csrf
                        <button type="submit" class="w-full px-4 py-3 bg-emerald-600 text-white font-bold rounded-xl hover:bg-emerald-700 shadow-lg shadow-emerald-200 transition-all">
                            Konfirmasi Pembayaran
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes modalFadeIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
.animate-modal { animation: modalFadeIn 0.2s ease-out; }
.scrollbar-thin::-webkit-scrollbar { height: 6px; }
.scrollbar-thin::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 3px; }
.scrollbar-thin::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 3px; }
.scrollbar-thin::-webkit-scrollbar-thumb:hover { background: #9ca3af; }
</style>

<script>
const eventsData = @json($eventsForJs->values());

let activeEventId = null;

function selectEvent(eventId) {
    activeEventId = eventId;

    // Toggle container visibility
    const placeholder = document.getElementById('denah-placeholder');
    const container = document.getElementById('denah-container');
    if (placeholder) placeholder.classList.add('hidden');
    if (container) container.classList.remove('hidden');

    document.querySelectorAll('.event-tab').forEach(tab => {
        tab.classList.remove('border-emerald-500', 'bg-emerald-50');
        tab.classList.add('border-transparent');
        tab.querySelectorAll('p, span').forEach(el => {
            el.classList.remove('text-emerald-700', 'text-emerald-600');
            el.classList.add('text-gray-700', 'text-gray-400');
        });
    });

    const activeTab = document.getElementById('tab-event-' + eventId);
    if (activeTab) {
        activeTab.classList.add('border-emerald-500', 'bg-emerald-50');
        activeTab.classList.remove('border-transparent');
        activeTab.querySelectorAll('p, span').forEach(el => {
            el.classList.remove('text-gray-700', 'text-gray-400');
            el.classList.add('text-emerald-700', 'text-emerald-600');
        });
    }

    renderEventDetail(eventId);

    // Update layout button link
    const layoutBtn = document.getElementById('btn-atur-layout');
    if (layoutBtn) {
        layoutBtn.href = `/admin/event/${eventId}/layout`;
    }
}

function renderEventDetail(eventId) {
    const event = eventsData.find(e => e.id === eventId);
    if (!event) return;

    const info = document.getElementById('event-info');
    info.innerHTML = `
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase font-semibold tracking-wide">Lokasi</p>
                <p class="font-medium text-gray-700 text-sm">${event.alamat || '-'}</p>
            </div>
        </div>
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase font-semibold tracking-wide">Tanggal</p>
                <p class="font-medium text-gray-700 text-sm">${event.tanggal}</p>
            </div>
        </div>
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase font-semibold tracking-wide">Penyelenggara</p>
                <p class="font-medium text-gray-700 text-sm">${event.penyelenggara || '-'}</p>
            </div>
        </div>
    `;

    const grid = document.getElementById('denah-grid');

    if (event.layout_config && event.layout_config.cols) {
        renderGridDenah(grid, event);
    } else {
        renderFlexDenah(grid, event);
    }
}

function renderGridDenah(container, event) {
    const config = event.layout_config;
    const cols = config.cols || 10;
    const rows = config.rows || 10;
    const cellSize = config.cellSize || 80;
    const cells = config.cells || {};

    container.className = "py-8 bg-gray-50/50 rounded-2xl border border-dashed border-gray-200 overflow-x-auto";
    container.style.display = 'flex';
    container.style.justifyContent = 'center';

    let html = `<div class="grid gap-0" style="grid-template-columns: repeat(${cols}, ${cellSize}px); grid-template-rows: repeat(${rows}, ${cellSize}px);">`;

    for (let r = 0; r < rows; r++) {
        for (let c = 0; c < cols; c++) {
            const key = r + '-' + c;
            const cell = cells[key];
            const cellType = cell ? cell.type : 'empty';

            if (cellType === 'stand') {
                const stand = event.stands.find(s => s.id === cell.stand_id);
                if (stand) {
                    let cls = '';
                    let icon = '';
                    const statusLower = stand.status.toLowerCase();
                    if (statusLower === 'terisi') {
                        cls = 'bg-emerald-100 text-emerald-700 border-2 border-emerald-300';
                        icon = `<svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>`;
                    } else if (statusLower === 'kosong') {
                        cls = 'bg-gray-100 text-gray-600 border-2 border-gray-200';
                    } else {
                        cls = 'bg-amber-100 text-amber-700 border-2 border-amber-300';
                    }
                    html += `<div style="grid-column: ${c + 1}; grid-row: ${r + 1};">
                        <button onclick='showStandDetail(${JSON.stringify(stand)}, ${JSON.stringify(event)})'
                            class="w-full h-full rounded-xl flex flex-col items-center justify-center transition-all hover:scale-105 active:scale-95 shadow-sm text-xs font-bold ${cls}"
                            style="width: ${cellSize - 4}px; height: ${cellSize - 4}px;">
                            <span>${stand.nomor}</span>
                            ${icon}
                        </button>
                    </div>`;
                }
            } else if (cellType === 'path') {
                html += `<div style="grid-column: ${c + 1}; grid-row: ${r + 1};" class="bg-gray-200 border border-gray-300/50"></div>`;
            } else {
                html += `<div style="grid-column: ${c + 1}; grid-row: ${r + 1};" class="bg-gray-50/50 border border-dashed border-gray-200"></div>`;
            }
        }
    }

    html += '</div>';
    container.innerHTML = html;
}

function renderFlexDenah(container, event) {
    container.className = "flex gap-8 justify-center items-start py-8 bg-gray-50/50 rounded-2xl border border-dashed border-gray-200 overflow-x-auto";
    
    const leftStands = event.stands.filter(s => s.sisi === 'kiri');
    const rightStands = event.stands.filter(s => s.sisi === 'kanan');

    const renderSide = (stands, side) => {
        return `
            <div class="flex flex-col gap-4 min-w-[100px] items-center">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2">${side} Side</p>
                ${stands.map(stand => {
                    let cls = '';
                    let icon = '';
                    const statusLower = stand.status.toLowerCase();
                    if (statusLower === 'terisi') {
                        cls = 'bg-emerald-100 text-emerald-700 border-2 border-emerald-300';
                        icon = `<svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>`;
                    } else if (statusLower === 'kosong') {
                        cls = 'bg-gray-100 text-gray-600 border-2 border-gray-200';
                    } else {
                        cls = 'bg-amber-100 text-amber-700 border-2 border-amber-300';
                    }
                    return `
                        <div class="relative group">
                            <button
                                onclick='showStandDetail(${JSON.stringify(stand)}, ${JSON.stringify(event)})'
                                class="w-20 h-20 rounded-xl flex flex-col items-center justify-center transition-all hover:scale-105 active:scale-95 shadow-sm ${cls}">
                                <span class="font-black text-sm">${stand.nomor}</span>
                                ${icon}
                            </button>
                            <button 
                                onclick="event.stopPropagation(); updateStandPosisi(${stand.id}, '${stand.sisi === 'kiri' ? 'kanan' : 'kiri'}', ${stand.urutan})"
                                class="absolute -top-2 ${side === 'Left' ? '-right-2' : '-left-2'} w-7 h-7 bg-white border border-gray-200 rounded-full flex items-center justify-center text-gray-400 hover:text-blue-600 hover:border-blue-300 shadow-lg opacity-0 group-hover:opacity-100 transition-all z-10"
                                title="Pindah ke sisi ${stand.sisi === 'kiri' ? 'Kanan' : 'Kiri'}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                            </button>
                        </div>
                    `;
                }).join('')}
                ${stands.length === 0 ? '<div class="w-20 h-20 border-2 border-dashed border-gray-200 rounded-xl"></div>' : ''}
            </div>
        `;
    };

    container.innerHTML = `
        ${renderSide(leftStands, 'Left')}
        <div class="w-16 self-stretch bg-gray-200 rounded-full border-x-2 border-dashed border-gray-300 flex flex-col items-center justify-center gap-12 py-8 relative overflow-hidden">
            <span class="rotate-90 text-[8px] font-black text-gray-400 whitespace-nowrap tracking-widest uppercase">${event.nama_jalan || 'JALAN UTAMA'}</span>
        </div>
        ${renderSide(rightStands, 'Right')}
    `;
}

function updateStandPosisi(standId, sisi, urutan) {
    if (!confirm(`Pindahkan stand ke sisi ${sisi}?`)) return;

    const url = `/admin/stand/${standId}/posisi`;

    fetch(url, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ sisi, urutan })
    })
    .then(async response => {
        const data = await response.json();
        if (response.ok && data.success) {
            // Find event and stand in local data to update UI without reload
            const eventIndex = eventsData.findIndex(e => e.id === activeEventId);
            if (eventIndex !== -1) {
                const standIndex = eventsData[eventIndex].stands.findIndex(s => s.id === standId);
                if (standIndex !== -1) {
                    eventsData[eventIndex].stands[standIndex].sisi = sisi;
                    // Re-render only the detail view
                    renderEventDetail(activeEventId);
                }
            }
        } else {
            console.error('Server error:', data);
            alert('Gagal memperbarui posisi stand: ' + (data.message || 'Error tidak diketahui'));
        }
    })
    .catch(error => {
        console.error('Fetch error:', error);
        alert('Terjadi kesalahan saat menghubungi server.');
    });
}

function showStandDetail(stand, event) {
    const badge = document.getElementById('detail-stand-badge');
    badge.textContent = stand.nomor;

    const statusLower = stand.status.toLowerCase();
    if (statusLower === 'terisi') {
        badge.className = 'inline-flex items-center justify-center px-6 py-3 rounded-xl text-2xl font-bold mb-5 bg-emerald-100 text-emerald-700';
    } else if (statusLower === 'kosong') {
        badge.className = 'inline-flex items-center justify-center px-6 py-3 rounded-xl text-2xl font-bold mb-5 bg-gray-100 text-gray-700';
    } else {
        badge.className = 'inline-flex items-center justify-center px-6 py-3 rounded-xl text-2xl font-bold mb-5 bg-amber-100 text-amber-700';
    }

    document.getElementById('detail-acara').textContent         = event.nama;
    document.getElementById('detail-alamat').textContent        = event.alamat || '-';
    document.getElementById('detail-tanggal').textContent       = event.tanggal;
    document.getElementById('detail-penyelenggara').textContent = event.penyelenggara || '-';
    document.getElementById('detail-harga').textContent         = 'Rp ' + Number(event.harga_stand).toLocaleString('id-ID');

    const statusEl = document.getElementById('detail-status');
    if (statusLower === 'terisi') {
        statusEl.innerHTML = '<span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700"><span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>Terisi</span>';
    } else if (statusLower === 'kosong') {
        statusEl.innerHTML = '<span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600"><span class="w-1.5 h-1.5 bg-gray-400 rounded-full"></span>Kosong</span>';
    } else {
        statusEl.innerHTML = '<span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-700"><span class="w-1.5 h-1.5 bg-amber-500 rounded-full"></span>Dipesan</span>';
    }

    const penyewaRow = document.getElementById('detail-penyewa-row');
    document.getElementById('detail-penyewa').textContent = stand.penyewa;
    penyewaRow.style.display = stand.penyewa !== '-' ? 'flex' : 'none';

    // Munculkan hapus stand hanya jika kosong
    const wrapperHapus = document.getElementById('wrapper-hapus-stand');
    const formHapus = document.getElementById('form-hapus-stand');
    if (statusLower === 'kosong') {
        wrapperHapus.classList.remove('hidden');
        formHapus.action = `/admin/stand/${stand.id}`;
    } else {
        wrapperHapus.classList.add('hidden');
    }

    document.getElementById('modal-detail-stand').classList.remove('hidden');
}

function openTambahStandModal() {
    if (!activeEventId) return alert('Pilih event terlebih dahulu.');
    const event = eventsData.find(e => e.id === activeEventId);
    if (!event) return;
    document.getElementById('ts-event-id').value = event.id;
    document.getElementById('ts-event-nama').textContent = event.nama;
    document.getElementById('modal-tambah-stand').classList.remove('hidden');
}

function openReviewPemesanan(pedagang, stand, event, jumlah, fotoBukti, urlKonfirmasi, urlTolak) {
    document.getElementById('rv-pedagang').textContent = pedagang;
    document.getElementById('rv-stand').textContent    = stand;
    document.getElementById('rv-event').textContent    = event;
    document.getElementById('rv-jumlah').textContent   = 'Rp ' + Number(jumlah).toLocaleString('id-ID');

    const container = document.getElementById('rv-bukti-container');
    if (fotoBukti && fotoBukti !== '') {
        container.innerHTML = `<a href="${fotoBukti}" target="_blank" title="Klik untuk memperbesar"><img src="${fotoBukti}" alt="Bukti Pembayaran" class="w-full object-contain max-h-[300px] hover:scale-105 transition-transform duration-300"></a>`;
    } else {
        container.innerHTML = `
            <div class="text-center p-6 text-gray-400">
                <svg class="w-10 h-10 mx-auto mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <p class="font-medium text-sm">Pemesan belum mengunggah bukti bayar atau file tidak ditemukan.</p>
            </div>
        `;
    }

    document.getElementById('form-review-konfirmasi').action = urlKonfirmasi;
    document.getElementById('form-review-tolak').action      = urlTolak;

    document.getElementById('modal-review-pemesanan').classList.remove('hidden');
}
</script>

@endsection
