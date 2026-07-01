@extends('layouts.app')

@section('title', 'Pesan Stand - UMKM Medokan Ayu')

@section('content')

<div class="mb-8">
    <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Pesan Stand</h1>
    <p class="text-gray-600 mt-1">Pilih event, lalu pilih stand yang tersedia</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="p-5 border-b border-gray-100">
                <div class="flex items-center gap-3 mb-1">
                    <span class="w-8 h-8 bg-emerald-600 text-white rounded-full flex items-center justify-center text-sm font-bold flex-shrink-0">1</span>
                    <h2 class="text-lg font-bold text-gray-800">Pilih Event</h2>
                </div>
                <p class="text-sm text-gray-500 ml-11">Klik card event untuk melihat stand</p>
            </div>
            <div class="p-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($events as $event)
                    @php
                        $kosong  = $event->stands->where('status','kosong')->count();
                        $total   = $event->stands->count();
                        $persen  = $total > 0 ? round((($total - $kosong) / $total) * 100) : 0;
                        $isPast  = $event->tanggal_selesai < now()->startOfDay();
                        
                        // Siapkan format array untuk JS
                        $eventArray = [
                            'id' => $event->id,
                            'nama' => $event->nama,
                            'alamat' => $event->lokasi,
                            'tanggal' => $event->tanggal_range,
                            'penyelenggara' => $event->penyelenggara,
                            'harga_stand' => $event->harga_stand,
                            'layout_config' => $event->layout_config,
                            'tanggal_selesai' => $event->tanggal_selesai->format('Y-m-d'),
                            'stands' => $event->stands->sortBy('urutan')->map(function($st) {
                                return [
                                    'id' => $st->id,
                                    'nomor' => $st->nomor,
                                    'status' => ucfirst($st->status),
                                    'sisi' => $st->sisi,
                                    'urutan' => $st->urutan,
                                    'penyewa' => '-'
                                ];
                            })->toArray()
                        ];
                    @endphp
                    <button
                        id="event-card-{{ $event->id }}"
                        data-event='@json($eventArray)'
                        onclick="{{ $isPast ? '' : "selectEvent(this)" }}"
                        class="event-card text-left p-5 rounded-xl border-2 transition-all duration-200 
                            {{ $isPast ? 'border-gray-200 bg-gray-100 opacity-60 cursor-not-allowed' : 'hover:shadow-lg hover:-translate-y-0.5 border-gray-200 bg-white hover:border-emerald-300 cursor-pointer' }}">
                        <div class="flex items-start justify-between mb-3">
                            @if($isPast)
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-gray-200 text-gray-500">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Selesai
                            </span>
                            @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold
                                {{ $kosong > 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                @if($kosong > 0)
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    {{ $kosong }} tersedia
                                @else
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                    Penuh
                                @endif
                            </span>
                            @endif
                            <span class="text-xs text-gray-400 font-bold">{{ $persen }}% terisi</span>
                        </div>
                        <h3 class="font-bold text-sm text-gray-800 mb-2 leading-tight line-clamp-2">{{ $event->nama }}</h3>
                        <div class="flex flex-wrap gap-3 text-xs text-gray-500 mb-3 font-medium">
                            <span class="flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                {{ $event->tanggal_range }}
                            </span>
                            <span class="flex items-center gap-1 font-bold text-emerald-600">
                                Rp {{ number_format($event->harga_stand, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-emerald-500 h-2 rounded-full transition-all duration-500" style="width: {{ $persen }}%"></div>
                        </div>
                        <p class="text-xs text-gray-400 mt-1.5 font-medium">{{ $total - $kosong }}/{{ $total }} stand terisi</p>
                    </button>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="p-5 border-b border-gray-100">
                <div class="flex items-center gap-3 mb-1">
                    <span class="w-8 h-8 bg-emerald-600 text-white rounded-full flex items-center justify-center text-sm font-bold flex-shrink-0">2</span>
                    <h2 class="text-lg font-bold text-gray-800">Pilih Stand</h2>
                </div>
                <p class="text-sm text-gray-500 ml-11">Klik stand berwarna abu-abu untuk memilih</p>
            </div>

            <div class="p-5">
                <div id="denah-placeholder" class="p-10 text-center">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <p class="text-sm font-medium text-gray-700">Belum ada event dipilih</p>
                    <p class="text-xs text-gray-400 mt-1">Klik salah satu card event di atas</p>
                </div>

                <div id="denah-container" class="hidden">
                    <div id="denah-event-header" class="p-4 bg-gradient-to-r from-emerald-50 to-white rounded-xl mb-5 border border-emerald-100">
                    </div>

                    <div id="denah-grid" class="grid grid-cols-4 sm:grid-cols-5 md:grid-cols-6 gap-3 mb-6"></div>

                    <div class="flex flex-wrap items-center gap-4 sm:gap-6 pt-4 border-t border-gray-100">
                        <span class="text-xs font-medium text-gray-500 uppercase tracking-wide">Legenda:</span>
                        <div class="flex items-center gap-2">
                            <div class="w-5 h-5 bg-emerald-100 border-2 border-emerald-300 rounded flex items-center justify-center">
                                <svg class="w-3 h-3 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <span class="text-sm text-gray-600">Terisi</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-5 h-5 bg-gray-100 border-2 border-gray-300 rounded cursor-pointer hover:border-emerald-400 transition-colors"></div>
                            <span class="text-sm text-gray-600">Tersedia</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-5 h-5 bg-amber-100 border-2 border-amber-300 rounded"></div>
                            <span class="text-sm text-gray-600">Dipesan</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-5 h-5 bg-blue-500 border-2 border-blue-600 rounded"></div>
                            <span class="text-sm text-gray-600">Dipilih</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="p-5 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <span id="step3-badge" class="w-8 h-8 bg-gray-300 text-white rounded-full flex items-center justify-center text-sm font-bold flex-shrink-0 transition-colors">3</span>
                    <div>
                        <h2 class="text-lg font-bold text-gray-800">Form Pemesanan</h2>
                        <p class="text-xs text-gray-500">Lengkapi data pemesanan</p>
                    </div>
                </div>
            </div>

            <div id="form-placeholder" class="p-10 text-center">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <p class="text-sm font-medium text-gray-700">Belum ada stand dipilih</p>
                <p class="text-xs text-gray-400 mt-1">Pilih stand berwarna abu-abu dari denah</p>
            </div>

            <form id="form-pesanan" action="{{ route('pedagang.sewa-stand.store') }}" method="POST" enctype="multipart/form-data" class="hidden p-5 space-y-4">
                @csrf
                <input type="hidden" name="event_id" id="form-event-id">
                <input type="hidden" name="stand_id" id="form-stand-id">
                <div class="p-4 bg-gradient-to-r from-emerald-50 to-emerald-100/50 border border-emerald-200 rounded-xl">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs text-emerald-700 uppercase font-semibold tracking-wide">Stand dipilih</span>
                        <button type="button" onclick="clearSelection()" class="text-xs text-gray-400 hover:text-red-500 transition-colors flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Batal
                        </button>
                    </div>
                    <p class="text-3xl font-bold text-emerald-700" id="form-nomor-stand">-</p>
                    <p class="text-sm text-emerald-600 mt-1" id="form-nama-event">-</p>
                </div>

                <div class="space-y-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1.5">Lokasi Event</label>
                        <input type="text" id="form-alamat" readonly placeholder="Pilih stand terlebih dahulu"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl bg-gray-50 text-sm text-gray-700">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1.5">Tanggal</label>
                            <input type="text" id="form-tanggal" readonly
                                class="w-full px-3 py-2.5 border border-gray-200 rounded-xl bg-gray-50 text-sm text-gray-700">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1.5">Harga Sewa</label>
                            <input type="text" id="form-harga" readonly
                                class="w-full px-3 py-2.5 border border-emerald-200 rounded-xl bg-emerald-50 text-sm text-emerald-700 font-bold">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-1.5">Penyelenggara</label>
                        <input type="text" id="form-penyelenggara" readonly
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl bg-gray-50 text-sm text-gray-700">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Bukti Pembayaran</label>
                        <label class="block border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-emerald-400 hover:bg-emerald-50/50 transition-all cursor-pointer">
                            <input type="file" name="bukti_bayar" id="form-bukti" accept="image/*,.pdf" class="hidden" onchange="handleFileUpload(this)" required>
                            <div id="upload-preview" class="hidden mb-3"></div>
                            <svg id="upload-icon" class="w-10 h-10 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <p id="upload-text" class="text-sm text-gray-600 font-medium">Klik untuk upload</p>
                            <p class="text-xs text-gray-400 mt-1">PNG, JPG, PDF (maks 2MB)</p>
                        </label>
                    </div>
                </div>
                <button type="submit" class="w-full px-6 py-3.5 bg-emerald-600 text-white rounded-xl font-semibold hover:bg-emerald-700 transition-colors shadow-lg shadow-emerald-200 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                    Kirim Pemesanan
                </button>
            </form>
        </div>

        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <div class="p-5 border-b border-gray-100">
                <h3 class="text-base font-bold text-gray-800">Stand Saya</h3>
            </div>
            <div class="p-5">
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

                @forelse($sewaStands as $sewa)
                <div class="mb-6 last:mb-0">
                    <div class="bg-gradient-to-br {{ $sewa->status_pembayaran === 'lunas' ? 'from-emerald-500 to-emerald-600 shadow-emerald-200' : ($sewa->status_pembayaran === 'menunggu_konfirmasi' ? 'from-amber-500 to-amber-600 shadow-amber-200' : 'from-red-500 to-red-600 shadow-red-200') }} rounded-xl p-5 text-white mb-4 shadow-lg">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-white/80 text-xs font-medium">Stand Dipesan</span>
                            @if($sewa->status_pembayaran === 'lunas')
                            <span class="px-2.5 py-0.5 bg-white/20 backdrop-blur rounded-full text-xs font-semibold flex items-center gap-1">
                                <span class="w-1.5 h-1.5 bg-white rounded-full"></span>Berlaku
                            </span>
                            @elseif($sewa->status_pembayaran === 'menunggu_konfirmasi')
                            <span class="px-2.5 py-0.5 bg-white/20 backdrop-blur rounded-full text-xs font-semibold flex items-center gap-1">
                                <span class="w-1.5 h-1.5 bg-white rounded-full animate-pulse"></span>Checking
                            </span>
                            @endif
                        </div>
                        <h3 class="text-3xl font-bold mb-1">{{ $sewa->stand->nomor }}</h3>
                        <p class="text-white/90 text-sm font-medium">{{ $sewa->event->nama }}</p>
                    </div>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between items-start py-2 border-b border-gray-100">
                            <span class="text-gray-500 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                                Lokasi
                            </span>
                            <span class="font-medium text-right text-xs max-w-[160px] leading-relaxed">{{ $sewa->event->lokasi }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                            <span class="text-gray-500 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                Tanggal Pesan
                            </span>
                            <span class="font-medium">{{ $sewa->tanggal_pesan->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2">
                            <span class="text-gray-500 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Status
                            </span>
                            @if($sewa->status_pembayaran === 'lunas')
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700"><span class="w-1.5 h-1.5 bg-green-500 rounded-full mr-1.5"></span>Lunas</span>
                            @elseif($sewa->status_pembayaran === 'menunggu_konfirmasi')
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">Menunggu</span>
                            @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">Ditolak</span>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center p-6 bg-gray-50 rounded-xl border border-dashed border-gray-200">
                    <p class="text-sm font-semibold text-gray-500">Belum ada stand yang Anda pesan.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script>
let activeEventId = null;
let selectedStand = null;
let selectedEvent = null;

function selectEvent(btnElement) {
    const event = JSON.parse(btnElement.dataset.event);
    const eventId = event.id;

    if (event.tanggal_selesai) {
        const selesai = new Date(event.tanggal_selesai + 'T23:59:59');
        if (selesai < new Date()) return;
    }
    activeEventId = eventId;
    selectedStand = null;
    selectedEvent = null;
    clearForm();

    // Toggle container visibility
    document.getElementById('denah-placeholder').classList.add('hidden');
    document.getElementById('denah-container').classList.remove('hidden');

    document.querySelectorAll('.event-card').forEach(card => {
        card.classList.remove('border-emerald-500', 'bg-emerald-50');
        card.classList.add('border-gray-200', 'bg-white');
    });
    
    btnElement.classList.remove('border-gray-200', 'bg-white');
    btnElement.classList.add('border-emerald-500', 'bg-emerald-50');

    renderDenah(event);
}

function renderDenah(event) {
    if (!event) return;

    const header = document.getElementById('denah-event-header');
    header.innerHTML = `
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="text-center sm:text-left">
                <h3 class="font-bold text-gray-800 text-base mb-1">${event.nama}</h3>
                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-x-4 gap-y-1 text-xs text-gray-500">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        ${event.alamat}
                    </span>
                    <span class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        ${event.tanggal}
                    </span>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-xs text-gray-500">Harga per stand:</span>
                <span class="px-3 py-1.5 bg-emerald-100 text-emerald-700 rounded-lg text-sm font-bold">
                    Rp ${Number(event.harga_stand).toLocaleString('id-ID')}
                </span>
            </div>
        </div>
    `;

    const grid = document.getElementById('denah-grid');

    if (event.layout_config && event.layout_config.cols) {
        renderGridDenah(grid, event);
    } else {
        renderFlexDenah(grid, event);
    }
}

function renderGridDenah(container, event) {
    const config = event.layout_config;
    const cols = config.cols || 10;
    const rows = config.rows || 10;
    const cellSize = config.cellSize || 80;
    const cells = config.cells || {};

    container.className = "py-8 bg-gray-50/50 rounded-2xl border border-dashed border-gray-200 overflow-x-auto";
    container.style.display = 'flex';
    container.style.justifyContent = 'center';

    let html = `<div class="grid gap-0" style="grid-template-columns: repeat(${cols}, ${cellSize}px); grid-template-rows: repeat(${rows}, ${cellSize}px);">`;

    for (let r = 0; r < rows; r++) {
        for (let c = 0; c < cols; c++) {
            const key = r + '-' + c;
            const cell = cells[key];
            const cellType = cell ? cell.type : 'empty';

            if (cellType === 'stand') {
                const stand = event.stands.find(s => s.id === cell.stand_id);
                if (stand) {
                    let cls = '';
                    let icon = '';
                    let clickable = false;

                    if (stand.status === 'Terisi') {
                        cls = 'bg-emerald-100 text-emerald-700 border-2 border-emerald-300 cursor-not-allowed opacity-80';
                        icon = `<svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>`;
                    } else if (stand.status === 'Kosong') {
                        cls = 'bg-gray-100 text-gray-600 border-2 border-gray-300 cursor-pointer hover:border-emerald-400 hover:bg-emerald-50 hover:scale-105';
                        clickable = true;
                    } else {
                        cls = 'bg-amber-100 text-amber-700 border-2 border-amber-300 cursor-not-allowed opacity-80';
                    }

                    const standData = {
                        id: stand.id,
                        nomor: stand.nomor,
                        status: stand.status,
                        event: event
                    };

                    const clickHandler = clickable
                        ? `onclick="selectStand(this, '${stand.nomor}', '${stand.status}')" data-stand='${JSON.stringify(standData).replace(/'/g, "&#39;")}'` 
                        : 'disabled';

                    html += `<div style="grid-column: ${c + 1}; grid-row: ${r + 1};">
                        <button id="stand-btn-${stand.nomor.replace('-','_')}"
                            ${clickHandler}
                            class="rounded-xl flex flex-col items-center justify-center text-xs font-medium transition-all duration-200 ${cls}"
                            style="width: ${cellSize - 4}px; height: ${cellSize - 4}px;">
                            <span class="font-bold text-xs leading-tight">${stand.nomor}</span>
                            ${icon}
                        </button>
                    </div>`;
                }
            } else if (cellType === 'path') {
                html += `<div style="grid-column: ${c + 1}; grid-row: ${r + 1};" class="bg-gray-200 border border-gray-300/50"></div>`;
            } else {
                html += `<div style="grid-column: ${c + 1}; grid-row: ${r + 1};" class="bg-gray-50/50 border border-dashed border-gray-200"></div>`;
            }
        }
    }

    html += '</div>';
    container.innerHTML = html;
}

function renderFlexDenah(container, event) {
    container.className = "flex gap-4 sm:gap-8 justify-center items-start py-8 bg-gray-50/50 rounded-2xl border border-dashed border-gray-200 overflow-x-auto cursor-grab active:cursor-grabbing";
    
    const leftStands = event.stands.filter(s => s.sisi === 'kiri');
    const rightStands = event.stands.filter(s => s.sisi === 'kanan');

    const renderSide = (stands, side) => {
        return `
            <div class="flex flex-col gap-3 min-w-[80px] items-center">
                <p class="text-[8px] font-black text-gray-400 uppercase tracking-widest mb-1">${side}</p>
                ${stands.map(stand => {
                    let cls = '';
                    let icon = '';
                    let clickable = false;

                    if (stand.status === 'Terisi') {
                        cls = 'bg-emerald-100 text-emerald-700 border-2 border-emerald-300 cursor-not-allowed opacity-80';
                        icon = `<svg class="w-3 h-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>`;
                    } else if (stand.status === 'Kosong') {
                        cls = 'bg-gray-100 text-gray-600 border-2 border-gray-300 cursor-pointer hover:border-emerald-400 hover:bg-emerald-50 hover:scale-105';
                        clickable = true;
                    } else {
                        cls = 'bg-amber-100 text-amber-700 border-2 border-amber-300 cursor-not-allowed opacity-80';
                    }

                    const standData = {
                        id: stand.id,
                        nomor: stand.nomor,
                        status: stand.status,
                        event: event
                    };

                    const clickHandler = clickable
                        ? `onclick="selectStand(this, '${stand.nomor}', '${stand.status}')" data-stand='${JSON.stringify(standData).replace(/'/g, "&#39;")}'` 
                        : 'disabled';

                    return `<button
                        id="stand-btn-${stand.nomor.replace('-','_')}"
                        ${clickHandler}
                        class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl flex flex-col items-center justify-center text-xs font-medium transition-all duration-200 ${cls}">
                        <span class="font-bold text-xs leading-tight">${stand.nomor}</span>
                        ${icon}
                    </button>`;
                }).join('')}
                ${stands.length === 0 ? '<div class="w-16 h-16 sm:w-20 sm:h-20 border-2 border-dashed border-gray-200 rounded-xl"></div>' : ''}
            </div>
        `;
    };

    container.innerHTML = `
        ${renderSide(leftStands, 'Kiri')}
        <div class="w-12 sm:w-16 self-stretch bg-gray-200 rounded-full border-x-2 border-dashed border-gray-300 flex flex-col items-center justify-center gap-12 py-8 relative overflow-hidden">
            <span class="rotate-90 text-[8px] font-black text-gray-400 whitespace-nowrap tracking-widest">JALAN</span>
        </div>
        ${renderSide(rightStands, 'Kanan')}
    `;
}

function selectStand(btnElement, nomor, status) {
    if (status !== 'Kosong') return;

    const data = JSON.parse(btnElement.dataset.stand);
    const event = data.event;
    if (!event) return;

    if (selectedStand) {
        const prevId = 'stand-btn-' + selectedStand.replace('-', '_');
        const prevBtn = document.getElementById(prevId);
        if (prevBtn) {
            prevBtn.classList.remove('bg-blue-500', 'text-white', 'border-blue-600', 'scale-105');
            prevBtn.classList.add('bg-gray-100', 'text-gray-600', 'border-gray-300');
        }
    }

    selectedStand = nomor;
    selectedEvent = event;

    const btnId = 'stand-btn-' + nomor.replace('-', '_');
    const btn = document.getElementById(btnId);
    if (btn) {
        btn.classList.remove('bg-gray-100', 'text-gray-600', 'border-gray-300', 'hover:border-emerald-400', 'hover:bg-emerald-50');
        btn.classList.add('bg-blue-500', 'text-white', 'border-blue-600', 'scale-105');
    }

    document.getElementById('form-event-id').value            = event.id;
    document.getElementById('form-stand-id').value            = data.id;
    document.getElementById('form-nomor-stand').textContent   = nomor;
    document.getElementById('form-nama-event').textContent    = event.nama;
    document.getElementById('form-alamat').value              = event.alamat;
    document.getElementById('form-tanggal').value             = event.tanggal;
    document.getElementById('form-harga').value               = 'Rp ' + Number(event.harga_stand).toLocaleString('id-ID');
    document.getElementById('form-penyelenggara').value       = event.penyelenggara;

    document.getElementById('form-placeholder').classList.add('hidden');
    document.getElementById('form-pesanan').classList.remove('hidden');
    document.getElementById('step3-badge').classList.remove('bg-gray-300');
    document.getElementById('step3-badge').classList.add('bg-emerald-600');

    document.getElementById('form-pesanan').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

function clearSelection() {
    if (selectedStand) {
        const btnId = 'stand-btn-' + selectedStand.replace('-', '_');
        const btn = document.getElementById(btnId);
        if (btn) {
            btn.classList.remove('bg-blue-500', 'text-white', 'border-blue-600', 'scale-105');
            btn.classList.add('bg-gray-100', 'text-gray-600', 'border-gray-300');
        }
    }
    selectedStand = null;
    selectedEvent = null;
    clearForm();
}

function clearForm() {
    document.getElementById('form-placeholder').classList.remove('hidden');
    document.getElementById('form-pesanan').classList.add('hidden');
    document.getElementById('step3-badge').classList.remove('bg-emerald-600');
    document.getElementById('step3-badge').classList.add('bg-gray-300');
    document.getElementById('form-bukti').value = '';
    resetUploadUI();
}

function handleFileUpload(input) {
    const file = input.files[0];
    if (!file) return;

    const preview = document.getElementById('upload-preview');
    const icon = document.getElementById('upload-icon');
    const text = document.getElementById('upload-text');

    if (file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" class="max-h-24 mx-auto rounded-lg shadow-sm">`;
            preview.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    } else {
        preview.innerHTML = `<div class="flex items-center justify-center gap-2 text-gray-600"><svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg><span class="text-sm font-medium">${file.name}</span></div>`;
        preview.classList.remove('hidden');
    }

    icon.classList.add('hidden');
    text.textContent = file.name;
    text.classList.add('text-emerald-600', 'font-semibold');
}

function resetUploadUI() {
    const preview = document.getElementById('upload-preview');
    const icon = document.getElementById('upload-icon');
    const text = document.getElementById('upload-text');
    
    preview.classList.add('hidden');
    preview.innerHTML = '';
    icon.classList.remove('hidden');
    text.textContent = 'Klik untuk upload';
    text.classList.remove('text-emerald-600', 'font-semibold');
}
</script>

@endsection
