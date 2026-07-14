@extends('layouts.app')

@section('title', 'Event & Bazar - UMKM Medokan Ayu')

@section('content')

<div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white py-12 mb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl md:text-4xl font-bold mb-2">Event & Bazar</h1>
        <p class="text-blue-100">Ikuti berbagai kegiatan dan event dari komunitas UMKM Medokan Ayu</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="flex flex-col md:flex-row gap-4 mb-8">
        <div class="flex-1">
            <div class="relative">
                <input type="text" id="eventSearch" onkeyup="filterEvents()" placeholder="Cari event..." class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <svg class="w-5 h-5 text-gray-400 absolute left-3 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
        </div>
        <div class="flex flex-wrap gap-2">
            <button onclick="setStatusFilter('semua')" class="filter-btn flex-1 sm:flex-none px-4 py-2 bg-blue-600 text-white rounded-xl font-medium hover:bg-blue-700 transition-colors text-sm" data-status="semua">Semua</button>
            <button onclick="setStatusFilter('akan_datang')" class="filter-btn flex-1 sm:flex-none px-4 py-2 bg-white text-gray-700 border border-gray-300 rounded-xl font-medium hover:bg-gray-50 transition-colors text-sm whitespace-nowrap" data-status="akan_datang">Akan Datang</button>
            <button onclick="setStatusFilter('selesai')" class="filter-btn flex-1 sm:flex-none px-4 py-2 bg-white text-gray-700 border border-gray-300 rounded-xl font-medium hover:bg-gray-50 transition-colors text-sm" data-status="selesai">Selesai</button>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8" id="eventGrid">
        @foreach($events as $event)
        <div class="event-card bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all group" data-status="{{ $event->status }}" data-nama="{{ strtolower($event->nama) }}">
            <div class="relative h-64 overflow-hidden">
                <img src="{{ $event->poster ? Storage::url($event->poster) : 'https://picsum.photos/seed/event' . $event->id . '/600/400' }}" alt="{{ $event->nama }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                <div class="absolute bottom-4 left-4 right-4">
                    <span class="inline-block px-3 py-1 rounded-full text-sm font-medium mb-2 {{ $event->status === 'akan_datang' ? 'bg-emerald-500 text-white' : ($event->status === 'berlangsung' ? 'bg-blue-500 text-white' : 'bg-gray-500 text-white') }}">
                        {{ $event->status_label }}
                    </span>
                </div>
            </div>
            <div class="p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-3 group-hover:text-blue-600 transition-colors">{{ $event->nama }}</h3>
                <div class="space-y-2 mb-4">
                    <div class="flex items-center text-gray-600">
                        <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        {{ $event->tanggal_range }}
                    </div>
                    <div class="flex items-center text-gray-600">
                        <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        {{ $event->lokasi }}
                    </div>
                </div>
                <p class="text-gray-600 mb-6">{{ Str::limit($event->deskripsi, 120) }}</p>
                <div class="flex gap-3">
                    @if($event->status === 'akan_datang')
                    <a href="{{ route('pedagang.sewa-stand') }}" class="flex-1 bg-blue-600 text-white py-3 rounded-xl font-medium hover:bg-blue-700 transition-colors text-center">
                        Daftar Partisipasi
                    </a>
                    @endif
                    <a href="{{ route('event.show', $event) }}" class="px-4 py-3 border border-gray-300 text-gray-700 rounded-xl font-medium hover:bg-gray-50 transition-colors">
                        Lihat Maps & Detail
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<script>
let currentStatus = 'semua';

function setStatusFilter(status) {
    currentStatus = status;
    
    // Update button styles
    document.querySelectorAll('.filter-btn').forEach(btn => {
        if (btn.dataset.status === status) {
            btn.classList.remove('bg-white', 'text-gray-700', 'border-gray-300');
            btn.classList.add('bg-blue-600', 'text-white');
        } else {
            btn.classList.add('bg-white', 'text-gray-700', 'border-gray-300');
            btn.classList.remove('bg-blue-600', 'text-white');
        }
    });
    
    filterEvents();
}

function filterEvents() {
    const search = document.getElementById('eventSearch').value.toLowerCase();
    
    document.querySelectorAll('.event-card').forEach(card => {
        const matchesSearch = card.dataset.nama.includes(search);
        const matchesStatus = currentStatus === 'semua' || card.dataset.status === currentStatus;
        
        if (matchesSearch && matchesStatus) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}
</script>
@endsection
