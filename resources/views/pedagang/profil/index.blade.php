@extends('layouts.app')

@section('title', 'Profil Usaha - UMKM Medokan Ayu')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Profil Usaha</h1>
    <p class="text-gray-600">Kelola informasi toko dan data usaha Anda</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h3 class="text-lg font-bold text-gray-800">Informasi Toko</h3>
            </div>
            <form class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Toko</label>
                        <input type="text" value="Toko Bu Budi" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Pemilik</label>
                        <input type="text" value="Budi Santoso" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Usaha</label>
                    <textarea rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">Toko Bu Budi adalah usaha handmade yang fokus pada produksi tas kanvas custom berkualitas tinggi. Didirikan pada tahun 2022, kami berkomitmen memberikan produk terbaik dengan harga terjangkau untuk memenuhi kebutuhan sehari-hari masyarakat Medokan Ayu.</textarea>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kategori Usaha</label>
                        <select class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            <option selected>Fashion & Kerajinan</option>
                            <option>Makanan & Minuman</option>
                            <option>Kebutuhan Rumah Tangga</option>
                            <option>Jasa</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tahun Berdiri</label>
                        <input type="number" value="2022" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Lengkap</label>
                    <textarea rows="2" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">Jl. Medokan Ayu No. 15, Kelurahan Medokan Ayu, Kecamatan Rungkut, Kota Surabaya, Jawa Timur 60295</textarea>
                </div>
                
                <div class="flex justify-end">
                    <button type="submit" class="px-6 py-3 bg-emerald-600 text-white rounded-xl font-medium hover:bg-emerald-700 transition-colors shadow-lg">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <div class="space-y-6">
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h3 class="text-lg font-bold text-gray-800">Logo Toko</h3>
            </div>
            <div class="p-6">
                <div class="flex flex-col items-center">
                    <div class="w-32 h-32 bg-emerald-100 rounded-2xl flex items-center justify-center mb-4 overflow-hidden">
                        <img src="https://picsum.photos/seed/logo/200/200" alt="Logo Toko" class="w-full h-full object-cover">
                    </div>
                    <button class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition-colors">
                        Ganti Logo
                    </button>
                    <p class="text-xs text-gray-500 mt-2">PNG, JPG sampai 2MB</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h3 class="text-lg font-bold text-gray-800">Informasi Kontak</h3>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" value="budi.santoso@email.com" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nomor WhatsApp</label>
                    <input type="tel" value="0812-3456-7890" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Instagram (opsional)</label>
                    <div class="relative">
                        <span class="absolute left-4 top-3 text-gray-400">@</span>
                        <input type="text" value="tokobubudi" class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-amber-50">
                <h3 class="text-lg font-bold text-amber-800">Peringatan</h3>
            </div>
            <div class="p-6">
                <p class="text-sm text-gray-600 mb-4">Pastikan informasi yang Anda berikan adalah benar dan dapat dipertanggungjawabkan.</p>
                <div class="flex items-start space-x-3">
                    <svg class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <p class="text-xs text-gray-500">Perubahan data akan diverifikasi oleh admin sebelum ditampilkan secara publik.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
