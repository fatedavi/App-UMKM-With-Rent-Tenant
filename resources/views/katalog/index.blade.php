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
                
                <form method="GET" action="{{ route('katalog') }}">
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pencarian</label>
                        <div class="relative">
                            <input type="text" name="search" placeholder="Cari produk..." value="{{ request('search') }}" class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                        <div class="space-y-2">
                            @php $kategoriDipilih = (array) request('kategori', []); @endphp
                            @foreach(['Makanan', 'Kerajinan', 'Fashion', 'Kebutuhan Rumah'] as $kat)
                            <label class="flex items-center">
                                <input type="checkbox" name="kategori[]" value="{{ $kat }}" @checked(in_array($kat, $kategoriDipilih)) class="w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500">
                                <span class="ml-2 text-sm text-gray-600">{{ $kat }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Rentang Harga</label>
                        <div class="space-y-2">
                            <input type="number" name="harga_min" placeholder="Min" value="{{ request('harga_min') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            <input type="number" name="harga_max" placeholder="Max" value="{{ request('harga_max') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        </div>
                    </div>
                    
                    <button type="submit" class="w-full bg-emerald-600 text-white py-2 rounded-lg font-medium hover:bg-emerald-700 transition-colors">
                        Terapkan Filter
                    </button>
                </form>
            </div>
        </aside>
        
        <div class="flex-1">
            <div class="flex items-center justify-between mb-6">
                <p class="text-gray-600">Menampilkan <span class="font-semibold">{{ $produks->firstItem() ?? 0 }}</span> – <span class="font-semibold">{{ $produks->lastItem() ?? 0 }}</span> dari <span class="font-semibold">{{ $produks->total() }}</span> produk</p>
                <form method="GET" action="{{ route('katalog') }}">
                    @foreach(request()->except('sort', 'page') as $key => $value)
                        @if(is_array($value))
                            @foreach($value as $v)
                                <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                            @endforeach
                        @else
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endif
                    @endforeach
                    <select name="sort" onchange="this.form.submit()" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        <option value="terbaru" @selected(!request('sort') || request('sort') == 'terbaru')>Terbaru</option>
                        <option value="harga_tertinggi" @selected(request('sort') == 'harga_tertinggi')>Harga Tertinggi</option>
                        <option value="harga_terendah" @selected(request('sort') == 'harga_terendah')>Harga Terendah</option>
                        <option value="terlaris" @selected(request('sort') == 'terlaris')>Terlaris</option>
                    </select>
                </form>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($produks as $produk)
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all group flex flex-col">
                    <div class="relative h-56 overflow-hidden bg-gray-50 flex-shrink-0">
                        <img src="{{ $produk->foto ? Storage::url($produk->foto) : 'https://picsum.photos/seed/produk'.$produk->id.'/400/300' }}" alt="{{ $produk->nama }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                        <span class="absolute top-3 left-3 bg-emerald-600 text-white text-xs font-medium px-3 py-1 rounded-full">
                            {{ $produk->kategori }}
                        </span>
                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                            <button onclick='openDetailModal({{ json_encode([
                                "id" => $produk->id,
                                "nama" => $produk->nama,
                                "harga" => $produk->harga,
                                "kategori" => $produk->kategori,
                                "deskripsi" => $produk->deskripsi,
                                "stok" => $produk->stok,
                                "toko" => $produk->user->nama_toko ?? "Toko Tidak Diketahui",
                                "telepon" => $produk->user->telepon ?? "",
                                "foto" => $produk->foto ? Storage::url($produk->foto) : "https://picsum.photos/seed/produk".$produk->id."/400/300",
                            ]) }})' class="bg-white text-gray-800 px-4 py-2 rounded-lg font-medium transform translate-y-4 group-hover:translate-y-0 transition-transform shadow-md">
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

{{-- Modal Detail Produk --}}
<div id="modal-detail" class="hidden fixed inset-0 z-50 overflow-y-auto" role="dialog">
    <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-detail')"></div>
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20">
        <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full animate-modal">
            <button onclick="closeModal('modal-detail')" class="absolute top-4 right-4 z-10 text-gray-400 hover:text-gray-600 bg-white/80 rounded-full p-1">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
            <div class="h-56 bg-gray-100 overflow-hidden">
                <img id="detail-foto" src="" alt="" class="w-full h-full object-cover">
            </div>
            <div class="p-6">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <span id="detail-kategori" class="inline-block bg-emerald-100 text-emerald-700 text-xs font-semibold px-3 py-1 rounded-full mb-2"></span>
                        <h3 id="detail-nama" class="text-xl font-bold text-gray-800"></h3>
                    </div>
                    <span id="detail-stok" class="text-xs font-medium px-2 py-1 rounded whitespace-nowrap ml-4"></span>
                </div>
                <div class="flex items-center text-sm text-gray-500 mb-4">
                    <svg class="w-4 h-4 mr-1 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span id="detail-toko" class="font-medium text-gray-700"></span>
                </div>
                <p id="detail-deskripsi" class="text-sm text-gray-600 mb-4 leading-relaxed"></p>
                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                    <span id="detail-harga" class="text-2xl font-bold text-emerald-600"></span>
                    <a id="detail-wa" href="#" target="_blank" class="inline-flex items-center bg-green-500 text-white px-5 py-2.5 rounded-xl font-medium hover:bg-green-600 transition-colors shadow-lg">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        Hubungi via WhatsApp
                    </a>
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
function openDetailModal(produk) {
    document.getElementById('detail-foto').src = produk.foto;
    document.getElementById('detail-foto').alt = produk.nama;
    document.getElementById('detail-nama').textContent = produk.nama;
    document.getElementById('detail-harga').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(produk.harga);
    document.getElementById('detail-kategori').textContent = produk.kategori;
    document.getElementById('detail-toko').textContent = produk.toko;
    document.getElementById('detail-deskripsi').textContent = produk.deskripsi || 'Belum ada deskripsi untuk produk ini.';

    const stokEl = document.getElementById('detail-stok');
    if (produk.stok > 0) {
        stokEl.textContent = 'Stok: ' + produk.stok;
        stokEl.className = 'text-xs font-medium px-2 py-1 rounded whitespace-nowrap ml-4 bg-gray-100 text-gray-600';
    } else {
        stokEl.textContent = 'Habis';
        stokEl.className = 'text-xs font-medium px-2 py-1 rounded whitespace-nowrap ml-4 bg-red-50 text-red-600 font-bold';
    }

    const waLink = document.getElementById('detail-wa');
    if (produk.telepon) {
        const noHp = produk.telepon.replace(/[^0-9]/g, '');
        const noWa = noHp.startsWith('0') ? '62' + noHp.slice(1) : (noHp.startsWith('62') ? noHp : '62' + noHp);
        const pesan = encodeURIComponent('Halo, saya tertarik dengan produk ' + produk.nama + ' dari ' + produk.toko + '. Apakah masih tersedia?');
        waLink.href = 'https://wa.me/' + noWa + '?text=' + pesan;
        waLink.classList.remove('hidden');
    } else {
        waLink.classList.add('hidden');
    }

    openModal('modal-detail');
}

function openModal(id) {
    document.getElementById(id).classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}
function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}
</script>
@endsection
