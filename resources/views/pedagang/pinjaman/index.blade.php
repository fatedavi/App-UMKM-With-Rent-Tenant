@extends('layouts.app')

@section('title', 'Pengajuan Pinjaman - UMKM Medokan Ayu')

@section('content')


<div class="mb-8">
    <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Pengajuan Pinjaman</h1>
    <p class="text-gray-600">Ajukan pinjaman modal usaha untuk mengembangkan bisnis Anda</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h3 class="text-lg font-bold text-gray-800">Form Pengajuan Pinjaman</h3>
            </div>
            <form class="p-6 space-y-6">
                <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-blue-600 mt-0.5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <h4 class="font-medium text-blue-800 mb-1">Informasi Pinjaman</h4>
                            <p class="text-sm text-blue-600">Bunga: 0.5% per bulan | Tenor: 3-12 bulan | Maksimal: Rp 10.000.000</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Pinjaman (Rp)</label>
                        <div class="relative">
                            <span class="absolute left-4 top-3 text-gray-500">Rp</span>
                            <input type="number" placeholder="0" class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" value="5000000">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tenor</label>
                        <select class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            <option>3 Bulan</option>
                            <option>6 Bulan</option>
                            <option selected>12 Bulan</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tujuan Pinjaman</label>
                    <select class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        <option selected>Modal Kerja</option>
                        <option>Pengadaan Barang</option>
                        <option>Pengembangan Usaha</option>
                        <option> Pembelian Peralatan</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Rencana Penggunaan Dana</label>
                    <textarea rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" placeholder="Jelaskan rencana penggunaan dana pinjaman...">Pengembangan usaha untuk membeli bahan baku tambahan dan memperbesar stok produk tas kanvas untuk memenuhi permintaan pasar yang semakin meningkat.</textarea>
                </div>

                <div class="bg-gray-50 rounded-xl p-4">
                    <h4 class="font-medium text-gray-800 mb-3">Simulasi Angsuran</h4>
                    <div class="grid grid-cols-3 gap-4 text-center">
                        <div>
                            <p class="text-sm text-gray-500">Pinjaman</p>
                            <p class="text-lg font-bold text-emerald-600">Rp 5.000.000</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Angsuran/Bulan</p>
                            <p class="text-lg font-bold text-gray-800">Rp 441.667</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Total Bunga</p>
                            <p class="text-lg font-bold text-amber-600">Rp 300.000</p>
                        </div>
                    </div>
                </div>

                <div class="flex items-start">
                    <input type="checkbox" class="w-5 h-5 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500 mt-0.5" checked>
                    <label class="ml-3 text-sm text-gray-600">
                        Saya menyatakan bahwa informasi yang diberikan adalah benar dan bertanggung jawab penuh atas pengembalian pinjaman sesuai ketentuan yang berlaku.
                    </label>
                </div>

                <button type="submit" class="w-full px-6 py-3 bg-emerald-600 text-white rounded-xl font-medium hover:bg-emerald-700 transition-colors shadow-lg">
                    Ajukan Pinjaman
                </button>
            </form>
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h3 class="text-lg font-bold text-gray-800">Riwayat Pinjaman</h3>
            </div>
            <div class="p-6 space-y-4">
                @forelse($riwayatPinjaman as $pinjaman)
                <div class="border border-gray-200 rounded-xl p-4">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <p class="font-bold text-emerald-600">Rp {{ number_format($pinjaman->jumlah, 0, ',', '.') }}</p>
                            <p class="text-sm text-gray-500">{{ $pinjaman->tenor }}</p>
                        </div>
                        @if($pinjaman->status === 'disetujui')
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">Disetujui</span>
                        @elseif($pinjaman->status === 'pending')
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">Pending</span>
                        @else
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800">Ditolak</span>
                        @endif
                    </div>
                    <p class="text-xs text-gray-500">{{ $pinjaman->created_at->format('d M Y') }}</p>
                    <p class="text-sm text-gray-600 mt-2">{{ $pinjaman->tujuan }}</p>
                    @if($pinjaman->catatan_admin)
                        <div class="mt-2 text-xs text-amber-700 bg-amber-50 p-2 rounded-lg border border-amber-100">
                            <b>Catatan Admin:</b> {{ $pinjaman->catatan_admin }}
                        </div>
                    @endif
                </div>
                @empty
                <div class="text-center py-6 text-gray-500 font-medium">Bulum ada riwayat pinjaman.</div>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h3 class="text-lg font-bold text-gray-800">Panduan</h3>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <div class="flex items-start">
                        <div class="w-8 h-8 bg-emerald-100 rounded-full flex items-center justify-center flex-shrink-0 mr-3">
                            <span class="text-emerald-600 font-bold text-sm">1</span>
                        </div>
                        <div>
                            <p class="font-medium text-gray-800">Isi Formulir</p>
                            <p class="text-sm text-gray-500">Lengkapi data pengajuan dengan benar</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="w-8 h-8 bg-emerald-100 rounded-full flex items-center justify-center flex-shrink-0 mr-3">
                            <span class="text-emerald-600 font-bold text-sm">2</span>
                        </div>
                        <div>
                            <p class="font-medium text-gray-800">Verifikasi Admin</p>
                            <p class="text-sm text-gray-500">Tim admin akan memverifikasi dalam 1-3 hari kerja</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="w-8 h-8 bg-emerald-100 rounded-full flex items-center justify-center flex-shrink-0 mr-3">
                            <span class="text-emerald-600 font-bold text-sm">3</span>
                        </div>
                        <div>
                            <p class="font-medium text-gray-800">Pencairan Dana</p>
                            <p class="text-sm text-gray-500">Dana akan dicairkan ke rekening Anda</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
