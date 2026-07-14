@php
    $config = $event->layout_config;
    $cols = $config['cols'] ?? 10;
    $rows = $config['rows'] ?? 10;
    $cellSize = $config['cellSize'] ?? 80;
    $cells = $config['cells'] ?? [];
    $mode = $mode ?? 'public';
    $showEmptyCells = $showEmptyCells ?? ($mode !== 'public');
    $roadName = $event->nama_jalan ?: 'JALAN UTAMA';
    $_eventInfo = ['nama' => $event->nama, 'alamat' => $event->alamat, 'tanggal' => $event->tanggal_range, 'penyelenggara' => $event->penyelenggara, 'harga_stand' => $event->harga_stand];
@endphp

<div class="grid gap-0" style="grid-template-columns: repeat({{ $cols }}, {{ $cellSize }}px); grid-template-rows: repeat({{ $rows }}, {{ $cellSize }}px);">
    @for($r = 0; $r < $rows; $r++)
        @for($c = 0; $c < $cols; $c++)
            @php
                $key = $r . '-' . $c;
                $cell = $cells[$key] ?? null;
                $cellType = $cell['type'] ?? 'empty';
            @endphp

            @if($cellType === 'stand')
                @php
                    $stand = $event->stands->firstWhere('id', $cell['stand_id']);
                @endphp
                @if($stand)
                    <div class="relative" style="grid-column: {{ $c + 1 }}; grid-row: {{ $r + 1 }};">
                        @if($mode === 'public' || $mode === 'admin-editor')
                            @include('event.partials.stand-card', ['stand' => $stand, 'side' => 'grid'])
                        @elseif($mode === 'admin')
                            @php
                                $statusLower = $stand->status;
                                $cls = match($statusLower) {
                                    'terisi' => 'bg-emerald-100 text-emerald-700 border-2 border-emerald-300',
                                    'kosong' => 'bg-gray-100 text-gray-600 border-2 border-gray-200',
                                    default => 'bg-amber-100 text-amber-700 border-2 border-amber-300',
                                };
                                $icon = $statusLower === 'terisi' ? '<svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>' : '';
                                $_standInfo = ['id' => $stand->id, 'nomor' => $stand->nomor, 'status' => ucfirst($stand->status)];
                            @endphp
                            <button onclick='showStandDetail(@json($_standInfo), @json($_eventInfo))'
                                class="w-full h-full rounded-xl flex flex-col items-center justify-center transition-all hover:scale-105 active:scale-95 shadow-sm text-xs font-bold {!! $cls !!}"
                                style="width: {{ $cellSize - 4 }}px; height: {{ $cellSize - 4 }}px;">
                                <span>{{ $stand->nomor }}</span>
                                {!! $icon !!}
                            </button>
                        @elseif($mode === 'merchant')
                            @php
                                $statusLower = $stand->status;
                                $isYours = ($selectedStandId ?? null) === $stand->id;
                                $cls = match(true) {
                                    $isYours => 'bg-emerald-500 text-white border-2 border-emerald-600 scale-110 shadow-lg shadow-emerald-200 ring-2 ring-emerald-300',
                                    $statusLower === 'terisi' => 'bg-emerald-100 text-emerald-600 border-2 border-emerald-300 opacity-60',
                                    $statusLower === 'kosong' => 'bg-gray-100 text-gray-600 border-2 border-gray-300 cursor-pointer hover:border-emerald-400 hover:bg-emerald-50 hover:scale-105',
                                    $statusLower === 'dipesan' => 'bg-amber-100 text-amber-600 border-2 border-amber-300 opacity-60',
                                    default => 'bg-gray-100 text-gray-600 border-2 border-gray-200',
                                };
                                $_merchantStandInfo = ['id' => $stand->id, 'nomor' => $stand->nomor, 'status' => ucfirst($statusLower), 'event' => ['id' => $event->id, 'nama' => $event->nama, 'alamat' => $event->lokasi, 'tanggal' => $event->tanggal_range, 'penyelenggara' => $event->penyelenggara, 'harga_stand' => $event->harga_stand]];
                            @endphp
                            <button
                                @if($statusLower === 'kosong')
                                onclick="selectStand(this, '{{ $stand->nomor }}', '{{ ucfirst($statusLower) }}')"
                                data-stand='@json($_merchantStandInfo)'
                                @endif
                                class="rounded-xl flex flex-col items-center justify-center transition-all text-xs font-bold {!! $cls !!}"
                                style="width: {{ $cellSize - 4 }}px; height: {{ $cellSize - 4 }}px;">
                                <span>{{ $stand->nomor }}</span>
                                @if($isYours)
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                @endif
                            </button>
                        @endif
                    </div>
                @endif
            @elseif($cellType === 'path')
                <div style="grid-column: {{ $c + 1 }}; grid-row: {{ $r + 1 }};"
                     class="bg-gray-200 border border-gray-300/50 flex items-center justify-center relative overflow-hidden">
                    <div class="absolute inset-0 opacity-5 bg-[url('https://www.transparenttextures.com/patterns/asphalt-light.png')]"></div>
                </div>
            @elseif($showEmptyCells)
                <div style="grid-column: {{ $c + 1 }}; grid-row: {{ $r + 1 }};"
                     class="bg-gray-50/50 border border-dashed border-gray-200"></div>
            @endif
        @endfor
    @endfor
</div>

@if($mode === 'public')
    <div class="absolute inset-0 pointer-events-none flex items-center justify-center">
        <span class="text-gray-400 font-black tracking-[0.8em] text-xs md:text-sm uppercase opacity-40 rotate-0 whitespace-nowrap select-none">{{ $roadName }}</span>
    </div>
@endif
