@extends('layouts.app')

@section('title', 'Detail Anggota ' . $user->name . ' - UMKM Medokan Ayu')

@section('content')

<div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between">
    <div>
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
            <a href="{{ route('admin.anggota') }}" class="hover:text-emerald-600 transition-colors">Manajemen Anggota</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-gray-700 font-medium">Detail</span>
        </div>
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Profil: {{ $user->name }}</h1>
    </div>
    
    <div class="mt-4 md:mt-0">
        <form action="{{ route('admin.anggota.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Peringatan: Menghapus akun akan menghapus seluruh data produk, riwayat pinjaman, dan riwayat sewa stand milik anggota ini. Lanjutkan?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="inline-flex items-center text-red-600 bg-red-50 px-4 py-2 rounded-xl font-bold hover:bg-red-100 border border-red-200 transition-colors shadow-sm">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                Hapus Akun Anggota
            </button>
        </form>
    </div>
</div>

{{-- Flash Messages --}}
@if(session('success'))
<div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-700 flex items-center gap-3">
    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    {{ session('success') }}
</div>
@endif

@if ($errors->any())
<div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-red-700">
    <ul class="list-disc list-inside text-sm">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Kolom Kiri: Form Edit Data -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-2xl shadow-md border-t-4 border-emerald-500 overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center text-emerald-600 text-2xl font-bold shadow-inner">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">{{ $user->nama_toko }}</h2>
                        <p class="text-sm text-gray-500">Terdaftar: {{ $user->tanggal_daftar ? $user->tanggal_daftar->format('d M Y') : '-' }}</p>
                    </div>
                </div>
            </div>
            
            <form action="{{ route('admin.anggota.update', $user->id) }}" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PUT')
                
                <div>
                    <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1.5">Nama Pemilik</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" required>
                </div>
                
                <div>
                    <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1.5">Nama Toko</label>
                    <input type="text" name="nama_toko" value="{{ old('nama_toko', $user->nama_toko) }}" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" required>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1.5">Status Akun</label>
                    <select name="status_akun" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 font-medium {{ $user->status_akun === 'aktif' ? 'text-emerald-700' : ($user->status_akun === 'nonaktif' ? 'text-red-600' : 'text-amber-600') }}">
                        <option value="aktif" {{ $user->status_akun == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="menunggu_verifikasi" {{ $user->status_akun == 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                        <option value="nonaktif" {{ $user->status_akun == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" required>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1.5">No WhatsApp/Telepon</label>
                    <input type="text" name="telepon" value="{{ old('telepon', $user->telepon) }}" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" required>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1.5">Alamat</label>
                    <textarea name="alamat" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" required>{{ old('alamat', $user->alamat) }}</textarea>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-emerald-600 text-white px-5 py-3 rounded-xl font-bold hover:bg-emerald-700 transition-colors shadow-lg shadow-emerald-200">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Kolom Kanan: Daftar Produk -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-md overflow-hidden h-full flex flex-col">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    Katalog Produk Toko
                </h3>
                <span class="bg-emerald-100 text-emerald-800 text-xs font-bold px-3 py-1 rounded-full">
                    {{ $user->produks->count() }} Produk
                </span>
            </div>

            <div class="p-6 flex-1 bg-gray-50/30">
                @if($user->produks->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($user->produks as $produk)
                    <div class="bg-white border border-gray-100 p-4 rounded-2xl shadow-sm hover:shadow-md transition-shadow group">
                        <div class="flex gap-4">
                            @if($produk->foto)
                            <img src="{{ Storage::url($produk->foto) }}" alt="{{ $produk->nama }}" class="w-20 h-20 object-cover rounded-xl border border-gray-100 shadow-sm group-hover:scale-105 transition-transform">
                            @else
                            <div class="w-20 h-20 bg-gray-50 rounded-xl border border-gray-100 flex items-center justify-center shadow-inner group-hover:scale-105 transition-transform">
                                <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <div class="flex justify-between items-start mb-1">
                                    <h4 class="font-bold text-gray-800 truncate pr-2" title="{{ $produk->nama }}">{{ $produk->nama }}</h4>
                                </div>
                                <span class="inline-block px-2 py-0.5 bg-gray-100 text-gray-600 text-[10px] uppercase tracking-wider font-bold rounded mb-2">
                                    {{ $produk->kategori ?? 'Umum' }}
                                </span>
                                <div class="flex items-end justify-between mt-1">
                                    <span class="font-bold text-emerald-600 text-sm">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
                                    <span class="text-xs font-medium {{ $produk->stok > 0 ? 'text-gray-500' : 'text-red-500' }}">
                                        Stok: {{ $produk->stok }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-3 pt-3 flex items-center justify-between border-t border-gray-50">
                            @if($produk->deskripsi)
                            <p class="text-xs text-gray-500 line-clamp-1 flex-1 pr-2" title="{{ $produk->deskripsi }}">{{ $produk->deskripsi }}</p>
                            @else
                            <p class="text-xs text-gray-400 italic flex-1 pr-2">Tanpa deskripsi</p>
                            @endif
                            <div class="flex items-center gap-1">
                                <button type="button" 
                                    onclick="openEditModal('{{ $produk->id }}', '{{ addslashes($produk->nama) }}', '{{ $produk->harga }}', '{{ $produk->stok }}', '{{ addslashes($produk->kategori) }}', '{{ addslashes($produk->deskripsi) }}')"
                                    class="p-1.5 text-blue-600 bg-blue-50 hover:bg-blue-100 rounded transition-colors" title="Edit Produk">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <form action="{{ route('admin.produk.destroy', $produk->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus produk ini secara permanen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-red-600 bg-red-50 hover:bg-red-100 rounded transition-colors" title="Hapus Produk">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="h-full flex flex-col items-center justify-center text-center p-8">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-4 border-4 border-white shadow-sm">
                        <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <h4 class="text-gray-700 font-bold mb-1">Tidak Ada Produk</h4>
                    <p class="text-gray-400 text-sm max-w-sm">Pedagang ini belum mengunggah produk atau jasa apapun ke katalog mereka.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

    </div>
</div>

<!-- Modal Edit Produk Admin -->
<div id="modal-edit" class="hidden fixed inset-0 z-[100] overflow-y-auto">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
            <div class="absolute inset-0 bg-gray-900 opacity-75" onclick="document.getElementById('modal-edit').classList.add('hidden')"></div>
        </div>

        <!-- This element is to trick the browser into centering the modal contents. -->
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div class="relative z-10 inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-xl sm:w-full">
            <div class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="text-lg font-bold text-gray-800">Edit Produk Anggota</h3>
                <button type="button" onclick="document.getElementById('modal-edit').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form id="form-edit" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Produk <span class="text-red-500">*</span></label>
                    <input type="text" name="nama" id="edit-nama" required class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Harga (Rp) <span class="text-red-500">*</span></label>
                        <input type="number" name="harga" id="edit-harga" required min="0" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Stok <span class="text-red-500">*</span></label>
                        <input type="number" name="stok" id="edit-stok" required min="0" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kategori <span class="text-red-500">*</span></label>
                    <select name="kategori" id="edit-kategori" required class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                        <option value="">Pilih Kategori</option>
                        <option value="Fashion">Fashion</option>
                        <option value="Kerajinan">Kerajinan</option>
                        <option value="Makanan">Makanan</option>
                        <option value="Kebutuhan Rumah">Kebutuhan Rumah</option>
                        <option value="Jasa">Jasa</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                    <textarea name="deskripsi" id="edit-deskripsi" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Ganti Foto Sampul Baru (opsional)</label>
                    <input type="file" name="foto" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-xl text-sm">
                    <p class="text-xs text-gray-400 mt-1">Biarkan kosong jika tidak ingin mengubah foto saat ini.</p>
                </div>
                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="document.getElementById('modal-edit').classList.add('hidden')" class="px-5 py-2.5 bg-white border border-gray-300 rounded-xl text-gray-700 font-bold hover:bg-gray-50 text-sm">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-emerald-600 text-white rounded-xl font-bold hover:bg-emerald-700 shadow-md text-sm">Simpan Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openEditModal(id, nama, harga, stok, kategori, deskripsi) {
    document.getElementById('edit-nama').value      = nama;
    document.getElementById('edit-harga').value     = harga;
    document.getElementById('edit-stok').value      = stok;
    document.getElementById('edit-kategori').value  = kategori;
    document.getElementById('edit-deskripsi').value = deskripsi == 'null' ? '' : deskripsi;
    
    document.getElementById('form-edit').action = `/admin/produk/${id}/update`;
    document.getElementById('modal-edit').classList.remove('hidden');
}
</script>

@endsection
