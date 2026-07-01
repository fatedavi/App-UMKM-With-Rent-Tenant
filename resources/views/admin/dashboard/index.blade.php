@extends('layouts.app')

@section('title', 'Dashboard Admin - UMKM Medokan Ayu')

@section('content')

<div class="mb-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Dashboard</h1>
            <p class="text-gray-600">Selamat datang di panel administrasi UMKM Medokan Ayu</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-8">
    <div class="bg-white rounded-2xl p-6 shadow-md hover:shadow-lg transition-shadow border border-gray-100">
        <div class="flex items-center justify-between mb-4">
            <div class="w-14 h-14 bg-emerald-100 rounded-xl flex items-center justify-center shadow-sm">
                <svg class="w-7 h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            @if($menuVerifikasi > 0)
                <span class="text-xs font-bold text-amber-600 bg-amber-50 px-3 py-1 rounded-full animate-pulse">{{ $menuVerifikasi }} Menunggu Verifikasi</span>
            @endif
        </div>
        <h3 class="text-3xl font-bold text-gray-800 mb-1">{{ $totalAnggota }}</h3>
        <p class="text-sm text-gray-600 font-medium">Total Anggota Aktif</p>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-md hover:shadow-lg transition-shadow border border-gray-100">
        <div class="flex items-center justify-between mb-4">
            <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center shadow-sm">
                <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
        </div>
        <h3 class="text-3xl font-bold text-gray-800 mb-1">{{ $totalEvent }}</h3>
        <p class="text-sm text-gray-600 font-medium">Total Event / Bazar</p>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-md hover:shadow-lg transition-shadow border border-gray-100">
        <div class="flex items-center justify-between mb-4">
            <div class="w-14 h-14 bg-amber-100 rounded-xl flex items-center justify-center shadow-sm">
                <svg class="w-7 h-7 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/>
                </svg>
            </div>
            @if($pendingStand > 0)
                <span class="text-xs font-bold text-amber-600 bg-amber-50 px-3 py-1 rounded-full animate-pulse">{{ $pendingStand }} Menunggu</span>
            @endif
        </div>
        <h3 class="text-3xl font-bold text-gray-800 mb-1">{{ $totalStand }}</h3>
        <p class="text-sm text-gray-600 font-medium">Total Stand Keseluruhan</p>
        <div class="flex gap-4 mt-3 text-xs text-gray-500">
            <span class="flex items-center gap-1"><span class="w-2 h-2 bg-emerald-400 rounded-full"></span> {{ $totalTerisi }} terisi</span>
            <span class="flex items-center gap-1"><span class="w-2 h-2 bg-amber-400 rounded-full"></span> {{ $pendingStand }} menunggu</span>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-md hover:shadow-lg transition-shadow border border-gray-100">
        <div class="flex items-center justify-between mb-4">
            <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center shadow-sm">
                <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            @if($totalPending > 0)
                <span class="text-sm font-medium text-purple-600 bg-purple-50 px-3 py-1 rounded-full">{{ $totalPending }} Pending</span>
            @endif
        </div>
        <h3 class="text-xl md:text-2xl lg:text-3xl font-bold text-gray-800 mb-1" title="Rp {{ number_format($totalRpPinjaman, 0, ',', '.') }}">
            @if($totalRpPinjaman >= 1000000)
                Rp {{ number_format($totalRpPinjaman / 1000000, 1, ',', '') }}jt
            @else
                Rp {{ number_format($totalRpPinjaman, 0, ',', '.') }}
            @endif
        </h3>
        <p class="text-sm text-gray-600 font-medium">Pinjaman Disetujui</p>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-emerald-50 rounded-xl p-4 border border-emerald-200 flex items-center gap-4">
        <div class="w-10 h-10 bg-emerald-200 rounded-lg flex items-center justify-center">
            <svg class="w-5 h-5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div>
            <p class="text-2xl font-bold text-emerald-800">{{ $eventAkanDatang }}</p>
            <p class="text-xs font-medium text-emerald-600">Akan Datang</p>
        </div>
    </div>
    <div class="bg-blue-50 rounded-xl p-4 border border-blue-200 flex items-center gap-4">
        <div class="w-10 h-10 bg-blue-200 rounded-lg flex items-center justify-center">
            <svg class="w-5 h-5 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
        </div>
        <div>
            <p class="text-2xl font-bold text-blue-800">{{ $eventBerlangsung }}</p>
            <p class="text-xs font-medium text-blue-600">Berlangsung</p>
        </div>
    </div>
    <div class="bg-gray-50 rounded-xl p-4 border border-gray-200 flex items-center gap-4">
        <div class="w-10 h-10 bg-gray-200 rounded-lg flex items-center justify-center">
            <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div>
            <p class="text-2xl font-bold text-gray-800">{{ $eventSelesai }}</p>
            <p class="text-xs font-medium text-gray-600">Selesai</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <h3 class="text-lg font-bold text-gray-800">Pinjaman Pending</h3>
            <a href="{{ route('admin.pinjaman') }}" class="text-sm text-emerald-600 hover:text-emerald-700 font-bold px-3 py-1.5 bg-emerald-50 rounded-lg transition-colors">Lihat Semua</a>
        </div>
        <div class="p-0 sm:p-6 overflow-x-auto w-full">
            <table class="w-full min-w-[500px]">
                <thead>
                    <tr class="text-left py-3 border-b border-gray-100 bg-gray-50/50">
                        <th class="px-6 sm:px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Pedagang</th>
                        <th class="px-6 sm:px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Jumlah</th>
                        <th class="px-6 sm:px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Tenor</th>
                        <th class="px-6 sm:px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-50">
                    @forelse($pinjamanTerbaru as $pinjaman)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 sm:px-4 py-4">
                            <p class="font-semibold text-gray-800">{{ $pinjaman->user->nama_toko ?? $pinjaman->user->name }}</p>
                            <p class="text-xs text-gray-500">{{ $pinjaman->tanggal_pengajuan ? $pinjaman->tanggal_pengajuan->format('d M Y') : '-' }}</p>
                        </td>
                        <td class="px-6 sm:px-4 py-4 font-bold text-emerald-600">Rp {{ number_format($pinjaman->jumlah, 0, ',', '.') }}</td>
                        <td class="px-6 sm:px-4 py-4 text-gray-600"><span class="bg-blue-50 text-blue-700 px-2 py-1 flex max-w-max rounded font-medium text-xs">{{ $pinjaman->tenor }}</span></td>
                        <td class="px-6 sm:px-4 py-4">
                            <a href="{{ route('admin.pinjaman') }}" class="text-emerald-600 hover:text-white hover:bg-emerald-600 border border-emerald-600 font-medium text-xs px-3 py-1.5 rounded-lg transition-colors">Review</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 sm:px-4 py-8 text-center text-gray-400 font-medium">Tidak ada pinjaman pending.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="bg-gradient-to-br from-emerald-600 via-emerald-500 to-teal-500 rounded-2xl shadow-md border border-emerald-400 overflow-hidden relative">
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-white/10 rounded-full blur-xl"></div>
        <div class="absolute -bottom-10 right-20 w-40 h-40 bg-white/10 rounded-full blur-xl"></div>
        
        <div class="p-6 border-b border-white/10 relative z-10">
            <h3 class="text-lg font-bold text-white">Status Website</h3>
        </div>
        <div class="p-6 relative z-10 space-y-4">
            <p class="text-emerald-50 leading-relaxed font-medium">Website UMKM Kelurahan Medokan Ayu kini sedang aktif. Pastikan untuk selalu memantau pendaftar baru jika ada pedagang yang membutuhkan verifikasi.</p>
            <div class="flex gap-4 mt-6">
                <a href="{{ route('admin.anggota.verifikasi') }}" class="inline-flex items-center gap-2 bg-white text-emerald-700 px-5 py-2.5 rounded-xl font-bold hover:bg-emerald-50 transition-colors shadow-lg">
                    Cek Pendaftar Baru
                    @if($menuVerifikasi > 0)
                        <span class="w-5 h-5 bg-amber-500 text-white text-xs rounded-full flex items-center justify-center">{{ $menuVerifikasi }}</span>
                    @endif
                </a>
            </div>
        </div>
    </div>

    @if($pendingStand > 0)
    <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <h3 class="text-lg font-bold text-gray-800">Pesanan Stand Menunggu Verifikasi</h3>
            <a href="{{ route('admin.stand.verifikasi') }}" class="text-sm text-emerald-600 hover:text-emerald-700 font-bold px-3 py-1.5 bg-emerald-50 rounded-lg transition-colors">Lihat Semua</a>
        </div>
        <div class="p-0 sm:p-6 overflow-x-auto w-full">
            <table class="w-full min-w-[500px]">
                <thead>
                    <tr class="text-left py-3 border-b border-gray-100 bg-gray-50/50">
                        <th class="px-6 sm:px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Pedagang</th>
                        <th class="px-6 sm:px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Stand</th>
                        <th class="px-6 sm:px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Event</th>
                        <th class="px-6 sm:px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Jumlah</th>
                        <th class="px-6 sm:px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-50">
                    @foreach($standPendingList as $s)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 sm:px-4 py-4">
                            <p class="font-semibold text-gray-800">{{ $s->user->nama_toko ?? $s->user->name }}</p>
                            <p class="text-xs text-gray-500">{{ $s->tanggal_pesan->format('d M Y') }}</p>
                        </td>
                        <td class="px-6 sm:px-4 py-4">
                            <span class="bg-amber-50 text-amber-700 px-2 py-1 inline-flex rounded font-bold text-xs">{{ $s->stand->nomor }}</span>
                        </td>
                        <td class="px-6 sm:px-4 py-4 text-gray-600 text-sm max-w-[150px] truncate">{{ $s->event->nama }}</td>
                        <td class="px-6 sm:px-4 py-4 font-bold text-emerald-600">Rp {{ number_format($s->jumlah_bayar, 0, ',', '.') }}</td>
                        <td class="px-6 sm:px-4 py-4">
                            <a href="{{ route('admin.stand.verifikasi') }}" class="text-emerald-600 hover:text-white hover:bg-emerald-600 border border-emerald-600 font-medium text-xs px-3 py-1.5 rounded-lg transition-colors">Verifikasi</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- Event Terbaru --}}
    @if($eventTerbaru->isNotEmpty())
    <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <h3 class="text-lg font-bold text-gray-800">Event Terbaru</h3>
            <a href="{{ route('admin.event') }}" class="text-sm text-emerald-600 hover:text-emerald-700 font-bold px-3 py-1.5 bg-emerald-50 rounded-lg transition-colors">Lihat Semua</a>
        </div>
        <div class="p-0 sm:p-6 overflow-x-auto w-full">
            <table class="w-full min-w-[500px]">
                <thead>
                    <tr class="text-left py-3 border-b border-gray-100 bg-gray-50/50">
                        <th class="px-6 sm:px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Event</th>
                        <th class="px-6 sm:px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Tanggal</th>
                        <th class="px-6 sm:px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Stand</th>
                        <th class="px-6 sm:px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-50">
                    @foreach($eventTerbaru as $ev)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 sm:px-4 py-4">
                            <p class="font-semibold text-gray-800">{{ $ev->nama }}</p>
                            <p class="text-xs text-gray-500">{{ $ev->lokasi }}</p>
                        </td>
                        <td class="px-6 sm:px-4 py-4 text-gray-600 text-sm">{{ $ev->tanggal_range }}</td>
                        <td class="px-6 sm:px-4 py-4">
                            <span class="bg-blue-50 text-blue-700 px-2 py-1 rounded font-semibold text-xs">{{ $ev->stands_count }} stand</span>
                        </td>
                        <td class="px-6 sm:px-4 py-4">
                            @if($ev->status === 'akan_datang')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-1.5"></span>Akan Datang
                                </span>
                            @elseif($ev->status === 'berlangsung')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    <span class="w-1.5 h-1.5 bg-blue-500 rounded-full mr-1.5 animate-pulse"></span>Berlangsung
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                    <span class="w-1.5 h-1.5 bg-gray-400 rounded-full mr-1.5"></span>Selesai
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection
