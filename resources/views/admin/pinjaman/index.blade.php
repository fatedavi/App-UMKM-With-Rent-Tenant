@extends('layouts.app')

@section('title', 'Verifikasi Pinjaman - UMKM Medokan Ayu')

@section('content')

@php
$collected        = $pinjamans;
$totalPengajuan   = $collected->count();
$totalDisetujui   = $collected->where('status', 'disetujui')->count();
$totalPending     = $collected->where('status', 'pending')->count();
$totalDitolak     = $collected->where('status', 'ditolak')->count();

$totalRpSemua     = $collected->sum('jumlah');
$totalRpDisetujui = $collected->where('status', 'disetujui')->sum('jumlah');
$totalRpPending   = $collected->where('status', 'pending')->sum('jumlah');
$totalRpDitolak   = $collected->where('status', 'ditolak')->sum('jumlah');

$pctDisetujui = $totalPengajuan > 0 ? round(($totalDisetujui / $totalPengajuan) * 100) : 0;
$pctPending   = $totalPengajuan > 0 ? round(($totalPending   / $totalPengajuan) * 100) : 0;
$pctDitolak   = $totalPengajuan > 0 ? round(($totalDitolak   / $totalPengajuan) * 100) : 0;
@endphp

{{-- Flash messages --}}
@if(session('success'))
<div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-700 flex items-center gap-3">
    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    {{ session('success') }}
</div>
@endif
@if(session('error'))
<div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-red-700 flex items-center gap-3">
    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    {{ session('error') }}
</div>
@endif

{{-- Header --}}
<div class="mb-8">
    <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Verifikasi Pinjaman</h1>
    <p class="text-gray-600 mt-1">Tinjau dan setujui pengajuan pinjaman modal usaha UMKM</p>
</div>

{{-- Hero Card --}}
<div class="bg-gradient-to-r from-emerald-600 via-emerald-500 to-teal-500 rounded-2xl p-6 mb-6 shadow-xl shadow-emerald-200 relative overflow-hidden">
    <div class="absolute -top-8 -right-8 w-40 h-40 bg-white/10 rounded-full"></div>
    <div class="absolute -bottom-10 right-24 w-28 h-28 bg-white/10 rounded-full"></div>

    <div class="relative grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-1">
            <p class="text-emerald-100 text-sm font-medium uppercase tracking-wide mb-1">Total Dana Dipinjamkan</p>
            <p class="text-4xl md:text-5xl font-extrabold text-white leading-tight">
                Rp {{ number_format($totalRpSemua, 0, ',', '.') }}
            </p>
            <p class="text-emerald-100 text-sm mt-2">dari {{ $totalPengajuan }} pengajuan total</p>
        </div>

        <div class="md:col-span-2 grid grid-cols-3 gap-4">
            <div class="bg-white/15 backdrop-blur rounded-xl p-4">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-emerald-100 text-xs font-medium">Disetujui</span>
                    <span class="text-xs bg-white/20 text-white px-2 py-0.5 rounded-full">{{ $pctDisetujui }}%</span>
                </div>
                <p class="text-white font-bold text-lg">Rp {{ number_format($totalRpDisetujui, 0, ',', '.') }}</p>
                <p class="text-emerald-100 text-xs mt-1">{{ $totalDisetujui }} pengajuan</p>
                <div class="mt-2 h-1 bg-white/20 rounded-full">
                    <div class="h-1 bg-white rounded-full" style="width:{{ $pctDisetujui }}%"></div>
                </div>
            </div>
            <div class="bg-white/15 backdrop-blur rounded-xl p-4">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-emerald-100 text-xs font-medium">Pending</span>
                    <span class="text-xs bg-white/20 text-white px-2 py-0.5 rounded-full">{{ $pctPending }}%</span>
                </div>
                <p class="text-white font-bold text-lg">Rp {{ number_format($totalRpPending, 0, ',', '.') }}</p>
                <p class="text-emerald-100 text-xs mt-1">{{ $totalPending }} pengajuan</p>
                <div class="mt-2 h-1 bg-white/20 rounded-full">
                    <div class="h-1 bg-amber-300 rounded-full" style="width:{{ $pctPending }}%"></div>
                </div>
            </div>
            <div class="bg-white/15 backdrop-blur rounded-xl p-4">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-emerald-100 text-xs font-medium">Ditolak</span>
                    <span class="text-xs bg-white/20 text-white px-2 py-0.5 rounded-full">{{ $pctDitolak }}%</span>
                </div>
                <p class="text-white font-bold text-lg">Rp {{ number_format($totalRpDitolak, 0, ',', '.') }}</p>
                <p class="text-emerald-100 text-xs mt-1">{{ $totalDitolak }} pengajuan</p>
                <div class="mt-2 h-1 bg-white/20 rounded-full">
                    <div class="h-1 bg-red-300 rounded-full" style="width:{{ $pctDitolak }}%"></div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Summary Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-2xl p-5 shadow-md border border-gray-100 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between mb-3">
            <p class="text-sm text-gray-500 font-medium">Total Pengajuan</p>
            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-gray-800">{{ $totalPengajuan }}</p>
        <p class="text-xs text-gray-400 mt-1">pengajuan masuk</p>
    </div>
    <div class="bg-white rounded-2xl p-5 shadow-md border border-gray-100 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between mb-3">
            <p class="text-sm text-gray-500 font-medium">Pending</p>
            <div class="w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-amber-600">{{ $totalPending }}</p>
        <p class="text-xs text-amber-500 mt-1 font-medium">Rp {{ number_format($totalRpPending, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-2xl p-5 shadow-md border border-gray-100 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between mb-3">
            <p class="text-sm text-gray-500 font-medium">Disetujui</p>
            <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-emerald-600">{{ $totalDisetujui }}</p>
        <p class="text-xs text-emerald-500 mt-1 font-medium">Rp {{ number_format($totalRpDisetujui, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-2xl p-5 shadow-md border border-gray-100 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between mb-3">
            <p class="text-sm text-gray-500 font-medium">Ditolak</p>
            <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-red-600">{{ $totalDitolak }}</p>
        <p class="text-xs text-red-400 mt-1 font-medium">Rp {{ number_format($totalRpDitolak, 0, ',', '.') }}</p>
    </div>
</div>

{{-- Tabel Pengajuan --}}
<div class="bg-white rounded-2xl shadow-md overflow-hidden">
    <div class="p-6 border-b border-gray-100">
        <div class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <div class="relative">
                    <input type="text" id="searchPinjaman" onkeyup="filterPinjaman()" placeholder="Cari pedagang..."
                        class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                    <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
            </div>
            <div>
                <select id="filterStatus" onchange="filterPinjaman()"
                    class="px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                    <option value="">Semua Status</option>
                    <option value="pending">Pending</option>
                    <option value="disetujui">Disetujui</option>
                    <option value="ditolak">Ditolak</option>
                </select>
            </div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[700px]">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">ID</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Pedagang</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Jumlah Pinjaman</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Tenor</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Tanggal</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100" id="tabelPinjaman">
                @forelse($pinjamans as $pinjaman)
                <tr class="hover:bg-gray-50 transition-colors pinjaman-row"
                    data-status="{{ $pinjaman->status }}"
                    data-pedagang="{{ strtolower($pinjaman->user->nama_toko ?? $pinjaman->user->name) }}">
                    <td class="px-6 py-4">
                        <span class="text-xs font-mono font-semibold text-gray-500 bg-gray-100 px-2 py-1 rounded-lg">
                            #{{ str_pad($pinjaman->id, 4, '0', STR_PAD_LEFT) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-gradient-to-br from-emerald-100 to-emerald-200 rounded-full flex items-center justify-center flex-shrink-0">
                                <span class="text-emerald-700 font-bold text-sm">{{ substr($pinjaman->user->name, 0, 1) }}</span>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">{{ $pinjaman->user->nama_toko ?? $pinjaman->user->name }}</p>
                                <p class="text-xs text-gray-400">{{ $pinjaman->tujuan }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-base font-bold text-emerald-600">Rp {{ number_format($pinjaman->jumlah, 0, ',', '.') }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-1 bg-blue-50 text-blue-700 rounded-lg text-xs font-semibold">
                            {{ $pinjaman->tenor }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                        {{ $pinjaman->tanggal_pengajuan ? $pinjaman->tanggal_pengajuan->format('d M Y') : '-' }}
                    </td>
                    <td class="px-6 py-4">
                        @if($pinjaman->status === 'pending')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                                <span class="w-1.5 h-1.5 bg-amber-500 rounded-full animate-pulse"></span>Pending
                            </span>
                        @elseif($pinjaman->status === 'disetujui')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>Disetujui
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>Ditolak
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        @if($pinjaman->status === 'pending')
                        <div class="flex items-center gap-2">
                            <form action="{{ route('admin.pinjaman.setujui', $pinjaman->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 text-white text-xs rounded-lg hover:bg-emerald-700 transition-all font-semibold hover:-translate-y-0.5 hover:shadow-md"
                                    onclick="return confirm('Setujui pinjaman ini?')">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Setujui
                                </button>
                            </form>
                            <form action="{{ route('admin.pinjaman.tolak', $pinjaman->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 border border-red-300 text-red-600 text-xs rounded-lg hover:bg-red-50 transition-all font-semibold"
                                    onclick="return confirm('Tolak pinjaman ini?')">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                    Tolak
                                </button>
                            </form>
                        </div>
                        @else
                        <span class="text-xs text-gray-400">Sudah diproses</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-gray-400">Belum ada pengajuan pinjaman.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between">
        <p class="text-sm text-gray-500" id="jumlahRow">Menampilkan {{ $pinjamans->count() }} data</p>
    </div>
</div>

<script>
function filterPinjaman() {
    const search = document.getElementById('searchPinjaman').value.toLowerCase();
    const status = document.getElementById('filterStatus').value;
    const rows   = document.querySelectorAll('.pinjaman-row');
    let visible  = 0;

    rows.forEach(row => {
        const matchSearch = row.dataset.pedagang.includes(search);
        const matchStatus = !status || row.dataset.status === status;
        const show = matchSearch && matchStatus;
        row.style.display = show ? '' : 'none';
        if (show) visible++;
    });

    document.getElementById('jumlahRow').textContent = `Menampilkan ${visible} data`;
}
</script>

@endsection
