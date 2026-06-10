@extends('layouts.app')

@section('title', 'Verifikasi Pesanan Stand - UMKM Medokan Ayu')

@section('content')

@php
$totalPending = $pending->count();
@endphp

<div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Verifikasi Pesanan Stand</h1>
        <p class="text-gray-600 mt-1">Daftar pemesanan stand yang menunggu konfirmasi pembayaran</p>
    </div>
    <a href="{{ route('admin.stand') }}"
        class="inline-flex items-center gap-2 bg-white border-2 border-emerald-500 text-emerald-600 px-5 py-2.5 rounded-xl font-semibold hover:bg-emerald-50 transition-all shadow-sm">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
        </svg>
        Kelola Stand & Denah
    </a>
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

{{-- Summary Card --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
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

{{-- Tabel Pesanan --}}
<div class="bg-white rounded-2xl shadow-md overflow-hidden">
    <div class="p-6 border-b border-gray-100">
        <h3 class="text-lg font-bold text-gray-800">Daftar Pesanan Stand</h3>
        <p class="text-sm text-gray-500 mt-1">Pesanan yang perlu dicek bukti pembayarannya</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[900px]">
            <thead class="bg-gray-50/80">
                <tr>
                    <th class="px-5 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Pedagang</th>
                    <th class="px-5 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Stand</th>
                    <th class="px-5 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Event</th>
                    <th class="px-5 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Tanggal Pesan</th>
                    <th class="px-5 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Jumlah Bayar</th>
                    <th class="px-5 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Bukti Bayar</th>
                    <th class="px-5 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($pending as $r)
                @php
                    $fotoBukti = $r->bukti_bayar ? Storage::url($r->bukti_bayar) : null;
                    $konfirmasiUrl = route('admin.stand.konfirmasi', $r->id);
                    $tolakUrl = route('admin.stand.tolak', $r->id);
                @endphp
                <tr class="hover:bg-amber-50/30 transition-colors">
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-gradient-to-br from-amber-100 to-amber-200 rounded-full flex items-center justify-center text-amber-700 font-semibold text-sm">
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
                        @if($fotoBukti)
                        <a href="{{ $fotoBukti }}" target="_blank"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-50 text-blue-600 rounded-lg text-xs font-semibold hover:bg-blue-100 transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            Lihat
                        </a>
                        @else
                        <span class="text-xs text-gray-400">Tidak ada</span>
                        @endif
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-2">
                            <button type="button"
                                onclick="openReview('{{ $r->id }}', '{{ $r->user->nama_toko ?? $r->user->name }}', '{{ $r->stand->nomor }}', '{{ addslashes($r->event->nama) }}', {{ $r->jumlah_bayar }}, '{{ $fotoBukti }}', '{{ $konfirmasiUrl }}', '{{ $tolakUrl }}')"
                                class="px-4 py-2 bg-emerald-50 text-emerald-600 text-xs rounded-lg hover:bg-emerald-100 font-semibold flex items-center gap-1.5 transition-all">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Proses Verifikasi
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-5 py-16 text-center">
                        <div class="flex flex-col items-center gap-3">
                            <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center">
                                <svg class="w-8 h-8 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <p class="text-gray-500 font-medium">Tidak ada pesanan stand yang menunggu verifikasi</p>
                            <p class="text-gray-400 text-sm">Semua pesanan sudah diproses</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Review --}}
<div id="modal-review-pemesanan" class="hidden fixed inset-0 z-50 overflow-y-auto">
    <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm" aria-hidden="true" onclick="document.getElementById('modal-review-pemesanan').classList.add('hidden')"></div>
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20">
        <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full animate-modal">
            <div class="absolute top-0 right-0 pt-4 pr-4">
                <button onclick="document.getElementById('modal-review-pemesanan').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                <h3 class="text-xl font-bold text-gray-800">Verifikasi Pesanan Stand</h3>
                <p class="text-sm text-gray-500 mt-1">Periksa bukti pembayaran sebelum menyetujui penyewaan ini.</p>
            </div>

            <div class="p-6">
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

                <div>
                    <h4 class="text-sm font-bold text-gray-700 mb-3">Bukti Pembayaran:</h4>
                    <div id="rv-bukti-container" class="border-2 border-dashed border-gray-200 rounded-xl bg-gray-50 overflow-hidden flex items-center justify-center min-h-[200px] mb-6">
                    </div>
                </div>

                <div class="flex gap-3 mt-6">
                    <form id="form-review-tolak" method="POST" class="flex-1" onsubmit="return confirm('Yakin ingin MENOLAK pesanan ini?')">
                        @csrf
                        <button type="submit" class="w-full px-4 py-3 bg-white border-2 border-red-200 text-red-600 font-bold rounded-xl hover:bg-red-50 hover:border-red-300 transition-all flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            Tolak
                        </button>
                    </form>

                    <form id="form-review-konfirmasi" method="POST" class="flex-[2]" onsubmit="return confirm('Yakin ingin KONFIRMASI pesanan ini?')">
                        @csrf
                        <button type="submit" class="w-full px-4 py-3 bg-emerald-600 text-white font-bold rounded-xl hover:bg-emerald-700 shadow-lg shadow-emerald-200 transition-all flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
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
</style>

<script>
function openReview(id, pedagang, stand, event, jumlah, fotoBukti, urlKonfirmasi, urlTolak) {
    document.getElementById('rv-pedagang').textContent = pedagang;
    document.getElementById('rv-stand').textContent    = stand;
    document.getElementById('rv-event').textContent    = event;
    document.getElementById('rv-jumlah').textContent   = 'Rp ' + Number(jumlah).toLocaleString('id-ID');

    const container = document.getElementById('rv-bukti-container');
    if (fotoBukti && fotoBukti !== 'null' && fotoBukti !== '') {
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
