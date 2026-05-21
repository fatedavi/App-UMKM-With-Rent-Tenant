@extends('layouts.app')

@section('title', 'Katalog Produk - UMKM Medokan Ayu')

@section('content')



<div class="bg-gradient-to-r from-emerald-600 to-emerald-700 text-white py-12 mb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl md:text-4xl font-bold mb-2">Katalog Produk</h1>
        <p class="text-emerald-100">Jelajahi berbagai produk berkualitas dari pelaku UMKM Medokan Ayu</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="flex flex-col lg:flex-row gap-8">
        <aside class="lg:w-64 flex-shrink-0">
            <div class="bg-white rounded-xl shadow-md p-6 sticky top-24">
                <h3 class="font-bold text-gray-800 mb-4">Filter</h3>
                
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pencarian</label>
                    <div class="relative">
                        <input type="text" placeholder="Cari produk..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                </div>
                
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                    <div class="space-y-2">
                        @foreach(['Makanan', 'Kerajinan', 'Fashion', 'Kebutuhan Rumah'] as $kategori)
                        <label class="flex items-center">
                            <input type="checkbox" class="w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500">
                            <span class="ml-2 text-sm text-gray-600">{{ $kategori }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
                
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Rentang Harga</label>
                    <div class="space-y-2">
                        <input type="number" placeholder="Min" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        <input type="number" placeholder="Max" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                </div>
                
                <button class="w-full bg-emerald-600 text-white py-2 rounded-lg font-medium hover:bg-emerald-700 transition-colors">
                    Terapkan Filter
                </button>
            </div>
        </aside>
        
        <div class="flex-1">
            <div class="flex items-center justify-between mb-6">
                <p class="text-gray-600">Menampilkan <span class="font-semibold">{{ $produks->count() }}</span> dari <span class="font-semibold">{{ $produks->total() }}</span> produk</p>
                <select class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    <option>Terbaru</option>
                    <option>Harga Tertinggi</option>
                    <option>Harga Terendah</option>
                    <option>Terlaris</option>
                </select>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($produks as $produk)
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all group flex flex-col">
                    <div class="relative h-56 overflow-hidden bg-gray-50 flex-shrink-0">
                        @if($produk->foto)
                            <img src="{{ Storage::url($produk->foto) }}" alt="{{ $produk->nama }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center transform group-hover:scale-110 transition-transform duration-500">
                                <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        @endif
                        <span class="absolute top-3 left-3 bg-emerald-600 text-white text-xs font-medium px-3 py-1 rounded-full">
                            {{ $produk->kategori }}
                        </span>
                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                            <button class="bg-white text-gray-800 px-4 py-2 rounded-lg font-medium transform translate-y-4 group-hover:translate-y-0 transition-transform shadow-md">
                                Lihat Detail
                            </button>
                        </div>
                    </div>
                    <div class="p-5 flex-1 flex flex-col">
                        <div class="flex items-start justify-between mb-2">
                            <h3 class="font-bold text-gray-800 group-hover:text-emerald-600 transition-colors line-clamp-1" title="{{ $produk->nama }}">{{ $produk->nama }}</h3>
                        </div>
                        <div class="flex items-center text-sm text-gray-500 mb-3">
                            <svg class="w-4 h-4 mr-1 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            <span class="line-clamp-1 border-b border-dashed border-gray-300">{{ $produk->user->nama_toko ?? 'Toko Tidak Diketahui' }}</span>
                        </div>
                        <p class="text-sm text-gray-600 mb-4 line-clamp-2 flex-1">{{ $produk->deskripsi ?? 'Belum ada deskripsi untuk produk ini.' }}</p>
                        <div class="flex items-end justify-between pt-4 border-t border-gray-100 mt-auto">
                            <div>
                                <span class="text-xl font-bold text-emerald-600">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
                            </div>
                            @if($produk->stok > 0)
                                <span class="text-xs text-gray-500 font-medium bg-gray-100 px-2 py-1 rounded">Stok: {{ $produk->stok }}</span>
                            @else
                                <span class="text-xs text-red-600 font-bold bg-red-50 px-2 py-1 rounded">Habis</span>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-1 sm:col-span-2 lg:col-span-3 text-center py-20 bg-white rounded-2xl shadow-sm border border-gray-100">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <h3 class="text-lg font-bold text-gray-700">Belum Ada Produk</h3>
                    <p class="text-gray-500 max-w-sm mx-auto mt-2 text-sm">Produk UMKM saat ini sedang kosong atau belum ada produk baru yang diunggah.</p>
                </div>
                @endforelse
            </div>
            
            <div class="mt-8 flex justify-center">
                {{ $produks->links('pagination::tailwind') }}
            </div>
        </div>
    </div>
</div>
@endsection
