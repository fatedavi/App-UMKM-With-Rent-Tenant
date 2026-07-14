@extends('layouts.app')

@section('title', $event->nama . ' - Detail Event')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('event') }}" class="inline-flex items-center text-blue-600 hover:text-blue-700 mb-4 transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Daftar Event
        </a>
        <h1 class="text-3xl font-bold text-gray-900">{{ $event->nama }}</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Sidebar Detail -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden sticky top-8">
                <div class="relative">
                    <img src="{{ $event->poster ? Storage::url($event->poster) : 'https://picsum.photos/seed/event' . $event->id . '/600/400' }}" alt="{{ $event->nama }}" class="w-full h-56 md:h-64 object-cover">
                    <div class="absolute top-4 right-4">
                        @if($event->status === 'akan_datang')
                            <span class="px-4 py-2 bg-emerald-500 text-white text-xs font-bold rounded-full shadow-lg backdrop-blur-md">Akan Datang</span>
                        @elseif($event->status === 'berlangsung')
                            <span class="px-4 py-2 bg-blue-500 text-white text-xs font-bold rounded-full shadow-lg animate-pulse">Berlangsung</span>
                        @else
                            <span class="px-4 py-2 bg-gray-500 text-white text-xs font-bold rounded-full shadow-lg">Selesai</span>
                        @endif
                    </div>
                </div>
                
                <div class="p-6 md:p-8">
                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 shrink-0 border border-blue-100">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-400 uppercase font-black tracking-widest mb-1">Waktu Pelaksanaan</p>
                                <p class="text-base font-bold text-gray-900 leading-tight">{{ $event->tanggal_range }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 shrink-0 border border-emerald-100">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-400 uppercase font-black tracking-widest mb-1">Lokasi Event</p>
                                <p class="text-base font-bold text-gray-900 leading-tight mb-1">{{ $event->lokasi }}</p>
                                <p class="text-xs text-gray-500 leading-relaxed">{{ $event->alamat }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-purple-50 rounded-2xl flex items-center justify-center text-purple-600 shrink-0 border border-purple-100">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-400 uppercase font-black tracking-widest mb-1">Penyelenggara</p>
                                <p class="text-base font-bold text-gray-900 leading-tight">{{ $event->penyelenggara ?? 'UMKM Medokan Ayu' }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-8 pt-8 border-t border-gray-100">
                        <h3 class="font-black text-gray-900 mb-4 text-xs uppercase tracking-[0.2em]">Deskripsi Acara</h3>
                        <p class="text-sm text-gray-600 leading-relaxed text-justify">{{ $event->deskripsi }}</p>
                    </div>

                    @if($event->status === 'akan_datang')
                    <div class="mt-8">
                        <a href="{{ route('pedagang.sewa-stand') }}" class="w-full inline-flex items-center justify-center gap-2 bg-emerald-600 text-white px-6 py-4 rounded-2xl font-bold hover:bg-emerald-700 transition-all shadow-lg shadow-emerald-200 group">
                            <span>Daftar Sewa Stand</span>
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Minimap Layout -->
        <div class="lg:col-span-2" x-data="{ activeStandId: null, scale: 1, translateX: 0, translateY: 0, isDragging: false, startX: 0, startY: 0 }">
            <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 p-4 md:p-8 h-full flex flex-col">
                <div class="flex flex-col md:flex-row md:items-center justify-between mb-6 gap-4">
                    <div>
                        <h3 class="font-black text-gray-900 text-xl md:text-2xl tracking-tight">Denah Stand Interaktif</h3>
                        <p class="text-sm text-gray-500 mt-1">Klik pada nomor stand untuk melihat informasi detail</p>
                        <!-- Mobile Tip -->
                        <div class="flex items-center gap-2 mt-2 md:hidden">
                            <div class="flex -space-x-2">
                                <div class="w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center border-2 border-white">
                                    <svg class="w-3 h-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0m-3 6a1.5 1.5 0 00-3 0v2a7.5 7.5 0 0015 0v-5a1.5 1.5 0 013 0m-6 3V11m0-5.5a1.5 1.5 0 013 0v4.5"/></svg>
                                </div>
                            </div>
                            <span class="text-[10px] font-bold text-blue-600 uppercase tracking-wider">Geser/Zoom denah dengan jari</span>
                        </div>
                    </div>
                    
                    <!-- Controls -->
                    <div class="flex items-center gap-3 self-end md:self-auto bg-gray-50 p-1.5 rounded-2xl border border-gray-100">
                        <button @click="scale = Math.max(0.5, scale - 0.25)" class="p-2.5 bg-white hover:bg-gray-50 text-gray-600 rounded-xl transition-all shadow-sm active:scale-95 border border-gray-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                        </button>
                        <span class="text-xs font-black text-gray-700 min-w-[45px] text-center" x-text="Math.round(scale * 100) + '%'">100%</span>
                        <button @click="scale = Math.min(2, scale + 0.25)" class="p-2.5 bg-white hover:bg-gray-50 text-gray-600 rounded-xl transition-all shadow-sm active:scale-95 border border-gray-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        </button>
                        <div class="w-px h-6 bg-gray-200 mx-1"></div>
                        <button @click="scale = 1; translateX = 0; translateY = 0" class="p-2.5 bg-white hover:bg-gray-50 text-blue-600 rounded-xl transition-all shadow-sm active:scale-95 border border-gray-100" title="Reset Tampilan">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Map Viewport -->
                <div class="relative bg-gray-50 rounded-2xl overflow-hidden border border-gray-200 flex-1 min-h-[600px] cursor-grab active:cursor-grabbing shadow-inner"
                    @mousedown="isDragging = true; startX = $event.clientX - translateX; startY = $event.clientY - translateY"
                    @mousemove="if(isDragging) { translateX = $event.clientX - startX; translateY = $event.clientY - startY }"
                    @mouseup="isDragging = false"
                    @mouseleave="isDragging = false"
                    @touchstart="isDragging = true; startX = $event.touches[0].clientX - translateX; startY = $event.touches[0].clientY - translateY"
                    @touchmove="if(isDragging) { translateX = $event.touches[0].clientX - startX; translateY = $event.touches[0].clientY - startY }"
                    @touchend="isDragging = false">
                    
                    <div class="absolute inset-0 transition-transform duration-200 ease-out flex items-center justify-center origin-center"
                        :style="`transform: scale(${scale}) translate(${translateX/scale}px, ${translateY/scale}px)`">
                        
                        <div class="p-24 md:p-32 flex justify-center min-w-max" @mousedown.stop @touchstart.stop>
                            @if($event->hasCustomLayout())
                                @include('layouts.partials.grid-denah', ['event' => $event, 'mode' => 'public', 'showEmptyCells' => false])
                            @else
                                @php
                                    $leftStands = $event->stands->where('sisi', 'kiri')->sortBy('urutan');
                                    $rightStands = $event->stands->where('sisi', 'kanan')->sortBy('urutan');
                                @endphp

                                <div class="flex gap-12 md:gap-20 items-center">
                                    <!-- Left Row -->
                                    <div class="flex flex-col gap-8 md:gap-10">
                                        @foreach($leftStands as $stand)
                                            @include('event.partials.stand-card', ['stand' => $stand, 'side' => 'left'])
                                        @endforeach
                                        @if($leftStands->isEmpty())
                                            <div class="w-24 h-24 border-2 border-dashed border-gray-200 rounded-2xl"></div>
                                        @endif
                                    </div>

                                    <!-- Road Area -->
                                    <div class="w-24 md:w-32 bg-gray-200 rounded-2xl border-x-4 border-dashed border-gray-300 flex flex-col items-center py-16 gap-24 self-stretch relative overflow-hidden">
                                        <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/asphalt-light.png')]"></div>
                                        <div class="absolute inset-0 flex flex-col justify-around py-20 pointer-events-none opacity-20">
                                            @for($i=0; $i<5; $i++)
                                                <div class="w-full h-1 bg-white border-b border-gray-400"></div>
                                            @endfor
                                        </div>
                                        <span class="rotate-90 text-gray-500 font-black tracking-[0.8em] text-xs md:text-sm whitespace-nowrap z-10 uppercase">{{ $event->nama_jalan ?: 'AREA JALAN UTAMA' }}</span>
                                        <span class="rotate-90 text-gray-500 font-black tracking-[0.4em] text-[10px] md:text-xs whitespace-nowrap uppercase z-10">{{ Str::limit($event->lokasi, 20) }}</span>
                                    </div>

                                    <!-- Right Row -->
                                    <div class="flex flex-col gap-8 md:gap-10">
                                        @foreach($rightStands as $stand)
                                            @include('event.partials.stand-card', ['stand' => $stand, 'side' => 'right'])
                                        @endforeach
                                        @if($rightStands->isEmpty())
                                            <div class="w-24 h-24 border-2 border-dashed border-gray-200 rounded-2xl"></div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Overlay Legend -->
                    <div class="absolute bottom-4 left-4 flex flex-wrap gap-2 pointer-events-none">
                        <div class="flex items-center bg-white/90 backdrop-blur px-2 py-1 rounded-lg border border-gray-100 shadow-sm">
                            <span class="w-2 h-2 bg-emerald-500 rounded-full mr-2"></span>
                            <span class="text-[10px] font-bold text-gray-700">Terisi</span>
                        </div>
                        <div class="flex items-center bg-white/90 backdrop-blur px-2 py-1 rounded-lg border border-gray-100 shadow-sm">
                            <span class="w-2 h-2 bg-blue-500 rounded-full mr-2"></span>
                            <span class="text-[10px] font-bold text-gray-700">Dipesan</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
