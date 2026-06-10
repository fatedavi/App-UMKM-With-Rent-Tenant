@extends('layouts.app')

@section('title', 'Pengajuan Pinjaman - UMKM Medokan Ayu')

@section('content')


{{-- Flash Message --}}
@if(session('success'))
<div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-700 flex items-center gap-3">
    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    {{ session('success') }}
</div>
@endif

@if($errors->any())
<div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-red-700">
    <ul class="list-disc list-inside text-sm">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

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
            <form action="{{ route('pedagang.pinjaman.store') }}" method="POST" class="p-6 space-y-6">
                @csrf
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
                            <input type="number" name="jumlah" placeholder="0" min="100000" max="10000000" class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" required>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tenor</label>
                        <select name="tenor" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" required>
                            <option value="3 Bulan">3 Bulan</option>
                            <option value="6 Bulan">6 Bulan</option>
                            <option value="12 Bulan" selected>12 Bulan</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tujuan Pinjaman</label>
                    <select name="tujuan" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" required>
                        <option value="Modal Kerja">Modal Kerja</option>
                        <option value="Pengadaan Barang">Pengadaan Barang</option>
                        <option value="Pengembangan Usaha">Pengembangan Usaha</option>
                        <option value="Pembelian Peralatan">Pembelian Peralatan</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Rencana Penggunaan Dana</label>
                    <textarea name="deskripsi" rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" placeholder="Jelaskan rencana penggunaan dana pinjaman..." required></textarea>
                </div>

                <div class="flex items-start">
                    <input type="checkbox" class="w-5 h-5 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500 mt-0.5" checked required>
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
                <div class="text-center py-6 text-gray-500 font-medium">Belum ada riwayat pinjaman.</div>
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
