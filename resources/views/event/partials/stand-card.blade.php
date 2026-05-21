<div class="relative">
    <button 
        @click="activeStandId === '{{ $stand->id }}' ? activeStandId = null : activeStandId = '{{ $stand->id }}'"
        class="w-20 h-20 md:w-24 md:h-24 rounded-2xl border-2 flex flex-col items-center justify-center transition-all shadow-sm relative group
        {{ $stand->status === 'kosong' ? 'bg-white border-gray-200 text-gray-400 hover:border-blue-400 hover:bg-blue-50/30' : '' }}
        {{ $stand->status === 'dipesan' ? 'bg-blue-50 border-blue-200 text-blue-500 hover:border-blue-400' : '' }}
        {{ $stand->status === 'terisi' ? 'bg-emerald-50 border-emerald-200 text-emerald-600 hover:border-emerald-400 shadow-emerald-100' : '' }}"
    >
        <span class="text-[10px] font-black uppercase tracking-widest mb-1 opacity-60">Stand</span>
        <span class="text-xl md:text-2xl font-black tracking-tighter">{{ $stand->nomor }}</span>
        
        @if($stand->status === 'terisi')
            <div class="absolute -top-2 -right-2 w-7 h-7 bg-emerald-500 text-white rounded-full flex items-center justify-center shadow-lg border-2 border-white">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
            </div>
        @endif

        <!-- Tooltip hint -->
        <div class="absolute -bottom-10 left-1/2 -translate-x-1/2 bg-gray-900 text-white text-[9px] font-black uppercase tracking-widest px-3 py-1.5 rounded-lg opacity-0 group-hover:opacity-100 transition-all pointer-events-none whitespace-nowrap z-10 shadow-xl translate-y-2 group-hover:translate-y-0">
            Detail Stand
        </div>
    </button>

    <!-- Popup / Chat Notif style -->
    <div 
        x-show="activeStandId === '{{ $stand->id }}'"
        x-cloak
        style="display: none;"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        @click.away="activeStandId = null"
        class="fixed md:absolute z-[100] w-[90vw] md:w-80 bg-white rounded-[2rem] shadow-2xl border border-gray-100 p-6 
        left-1/2 -translate-x-1/2 top-1/2 -translate-y-1/2 md:translate-y-0
        md:left-auto md:translate-x-0
        {{ $side === 'left' ? 'md:left-full md:ml-8 md:top-0 origin-center md:origin-left' : 'md:right-full md:mr-8 md:top-0 origin-center md:origin-right' }}"
    >
        <!-- Arrow (Desktop only) -->
        <div class="hidden md:block absolute top-10 w-5 h-5 bg-white border-l border-t border-gray-100 
            {{ $side === 'left' ? '-left-2.5 rotate-[-45deg]' : '-right-2.5 rotate-[135deg]' }}">
        </div>

        <!-- Close Button (Mobile only) -->
        <button @click="activeStandId = null" class="md:hidden absolute -top-3 -right-3 w-10 h-10 bg-white rounded-full shadow-xl border border-gray-100 flex items-center justify-center text-gray-400 hover:text-red-500 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        @if($stand->status === 'terisi')
            <div class="relative">
                @if($stand->penyewa)
                    <div class="flex items-center gap-4 mb-6">
                        <div class="relative">
                            <img src="{{ $stand->penyewa->user->foto_profil ? asset('storage/' . $stand->penyewa->user->foto_profil) : 'https://ui-avatars.com/api/?name=' . urlencode($stand->penyewa->user->name) . '&background=10b981&color=fff' }}" class="w-16 h-16 rounded-2xl border-4 border-emerald-50 shadow-sm object-cover">
                            <div class="absolute -bottom-1 -right-1 w-6 h-6 bg-emerald-500 rounded-full border-2 border-white flex items-center justify-center shadow-md">
                                <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            </div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="font-black text-gray-900 leading-tight truncate text-lg">{{ $stand->penyewa->user->nama_toko ?? $stand->penyewa->user->name }}</h4>
                            <div class="flex items-center gap-1.5 mt-1">
                                <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                                <p class="text-[10px] text-emerald-600 font-black uppercase tracking-widest">Toko Aktif</p>
                            </div>
                        </div>
                    </div>

                    @if($stand->penyewa->user->alamat)
                        <div class="bg-gray-50 rounded-2xl p-4 mb-6">
                            <p class="text-[10px] text-gray-400 uppercase font-black tracking-widest mb-1">Lokasi Asal</p>
                            <p class="text-xs text-gray-700 leading-relaxed line-clamp-2 font-medium">{{ $stand->penyewa->user->alamat }}</p>
                        </div>
                    @endif

                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.15em]">Produk Unggulan</p>
                            <span class="text-[10px] text-blue-600 font-bold">Terbaru</span>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            @forelse($stand->penyewa->user->produks->take(4) as $produk)
                                <div class="relative group/prod overflow-hidden rounded-2xl border border-gray-100">
                                    <div class="w-full aspect-square bg-gray-50 flex-shrink-0">
                                        <img src="{{ $produk->foto ? asset('storage/' . $produk->foto) : 'https://picsum.photos/seed/prod'.$produk->id.'/150/150' }}" class="w-full h-full object-cover group-hover/prod:scale-110 transition-transform duration-500">
                                    </div>
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover/prod:opacity-100 transition-opacity flex flex-col justify-end p-2">
                                        <p class="text-[8px] font-black text-white truncate">{{ $produk->nama }}</p>
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-2 py-8 bg-gray-50 rounded-2xl border border-dashed border-gray-200 flex flex-col items-center justify-center">
                                    <svg class="w-8 h-8 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Belum ada foto</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div class="mt-8 flex gap-3">
                        <a href="{{ route('katalog') }}?user={{ $stand->penyewa->user_id }}" class="flex-1 bg-gray-900 text-white text-center py-4 rounded-2xl text-xs font-black hover:bg-gray-800 transition-all shadow-lg shadow-gray-200">
                            Profil Lengkap
                        </a>
                        @if($stand->penyewa->user->telepon)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $stand->penyewa->user->telepon) }}" target="_blank" class="w-14 bg-emerald-500 text-white flex items-center justify-center rounded-2xl hover:bg-emerald-600 transition-all shadow-lg shadow-emerald-100">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L0 24l6.335-1.662c1.72.937 3.659 1.431 5.63 1.432h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                            </a>
                        @endif
                    </div>
                @else
                    <div class="text-center py-12">
                        <div class="w-20 h-20 bg-emerald-50 text-emerald-500 rounded-3xl flex items-center justify-center mx-auto mb-6 border border-emerald-100 shadow-inner">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <h4 class="font-black text-gray-900 text-xl mb-2">Stand Terisi</h4>
                        <p class="text-sm text-gray-500 px-4">Pedagang sedang melakukan persiapan di lokasi bazar.</p>
                    </div>
                @endif
            </div>
        @elseif($stand->status === 'dipesan')
            <div class="text-center py-10">
                @if($stand->penyewa)
                    <div class="flex flex-col items-center">
                        <div class="relative mb-4">
                            <img src="{{ $stand->penyewa->user->foto_profil ? asset('storage/' . $stand->penyewa->user->foto_profil) : 'https://ui-avatars.com/api/?name=' . urlencode($stand->penyewa->user->name) . '&background=3b82f6&color=fff' }}" class="w-16 h-16 rounded-2xl border-4 border-blue-50 shadow-sm object-cover opacity-60">
                            <div class="absolute -bottom-1 -right-1 w-6 h-6 bg-blue-500 rounded-full border-2 border-white flex items-center justify-center shadow-md">
                                <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                        </div>
                        <h4 class="font-black text-gray-900 text-sm truncate w-full px-2">{{ $stand->penyewa->user->nama_toko ?? $stand->penyewa->user->name }}</h4>
                        <span class="inline-block mt-3 px-4 py-1.5 bg-blue-50 text-blue-600 rounded-full text-[10px] font-black uppercase tracking-widest border border-blue-100">Verifikasi Pembayaran</span>
                    </div>
                @else
                    <div class="w-16 h-16 bg-blue-50 text-blue-500 rounded-3xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h4 class="font-black text-gray-900 text-lg">Stand Dipesan</h4>
                @endif
                <p class="text-[10px] text-gray-400 px-4 mt-4 font-bold uppercase tracking-widest">Sedang diproses oleh admin</p>
            </div>
        @else
            <div class="text-center py-10">
                <div class="w-20 h-20 bg-gray-50 text-gray-400 rounded-3xl flex items-center justify-center mx-auto mb-6 border border-gray-100">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h4 class="font-black text-gray-900 text-xl mb-2">Stand Tersedia</h4>
                <p class="text-sm text-gray-500 px-4 mb-8">Kesempatan terbaik untuk memajukan usaha Anda di lokasi strategis!</p>
                <a href="{{ route('pedagang.sewa-stand') }}" class="inline-flex items-center justify-center bg-emerald-600 text-white px-8 py-4 rounded-2xl text-xs font-black hover:bg-emerald-700 transition-all shadow-lg shadow-emerald-200">
                    Sewa Stand Sekarang
                </a>
            </div>
        @endif
    </div>
</div>