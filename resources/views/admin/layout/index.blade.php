@extends('layouts.app')

@section('title', 'Atur Layout Denah - ' . $event->nama)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Header --}}
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <a href="{{ route('admin.stand') }}" class="inline-flex items-center text-blue-600 hover:text-blue-700 mb-2 transition-colors text-sm">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Manajemen Stand
            </a>
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Atur Layout Denah</h1>
            <p class="text-gray-500 mt-1">Event: <span class="font-semibold text-emerald-600">{{ $event->nama }}</span></p>
        </div>
        <div class="flex items-center gap-3">
            <form action="{{ route('admin.event.layout.reset', $event) }}" method="POST" onsubmit="return confirm('Reset layout akan menghapus semua pengaturan kustom. Lanjutkan?')">
                @csrf
                <button type="submit" class="px-4 py-2.5 bg-white border-2 border-red-200 text-red-600 rounded-xl font-semibold hover:bg-red-50 hover:border-red-300 transition-all text-sm">
                    Reset ke Default
                </button>
            </form>
            <button onclick="saveLayout()" class="px-6 py-2.5 bg-emerald-600 text-white rounded-xl font-semibold hover:bg-emerald-700 transition-all shadow-lg shadow-emerald-200 flex items-center gap-2 text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Simpan Layout
            </button>
        </div>
    </div>

    {{-- Flash --}}
    @if(session('success'))
    <div class="mb-4 p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-700 flex items-center gap-3">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        {{ session('success') }}
    </div>
    @endif

    {{-- Flash JSON hilang --}}
    <div id="flash-success" class="hidden mb-4 p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-700 flex items-center gap-3">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span id="flash-success-text">Layout berhasil disimpan!</span>
    </div>

    {{-- Editor Area --}}
    <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
        {{-- Toolbar --}}
        <div class="p-4 border-b border-gray-100 bg-gray-50/50 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                {{-- Tools --}}
                <div class="flex bg-white rounded-xl border border-gray-200 p-1 shadow-sm">
                    <button id="tool-select" onclick="setTool('select')" class="tool-btn px-3 py-2 rounded-lg text-sm font-medium transition-all bg-emerald-100 text-emerald-700" title="Pilih & letakkan stand">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </button>
                    <button id="tool-path" onclick="setTool('path')" class="tool-btn px-3 py-2 rounded-lg text-sm font-medium transition-all text-gray-500 hover:text-gray-700" title="Gambar jalan">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                    </button>
                    <button id="tool-erase" onclick="setTool('erase')" class="tool-btn px-3 py-2 rounded-lg text-sm font-medium transition-all text-gray-500 hover:text-gray-700" title="Hapus stand/path">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </div>

                <div class="w-px h-8 bg-gray-200"></div>

                {{-- Grid size --}}
                <div class="flex items-center gap-2">
                    <label class="text-xs text-gray-500 font-medium whitespace-nowrap">Grid:</label>
                    <input id="grid-cols" type="number" min="3" max="50" value="{{ $event->layoutConfig('cols') ?? 10 }}" class="w-16 px-2 py-1.5 border border-gray-200 rounded-lg text-sm text-center">
                    <span class="text-gray-400 text-xs">x</span>
                    <input id="grid-rows" type="number" min="3" max="50" value="{{ $event->layoutConfig('rows') ?? 10 }}" class="w-16 px-2 py-1.5 border border-gray-200 rounded-lg text-sm text-center">
                    <button onclick="resizeGrid()" class="px-3 py-1.5 bg-blue-50 text-blue-600 rounded-lg text-xs font-semibold hover:bg-blue-100 transition-all">Ubah</button>
                </div>

                <div class="w-px h-8 bg-gray-200"></div>

                {{-- Cell size --}}
                <div class="flex items-center gap-2">
                    <label class="text-xs text-gray-500 font-medium whitespace-nowrap">Ukuran:</label>
                    @php $_curCellSize = $event->layoutConfig('cellSize') ?? 80; @endphp
                    <select id="cell-size" class="px-2 py-1.5 border border-gray-200 rounded-lg text-sm">
                        <option value="60" {{ $_curCellSize == 60 ? 'selected' : '' }}>Kecil</option>
                        <option value="80" {{ $_curCellSize == 80 ? 'selected' : '' }}>Sedang</option>
                        <option value="100" {{ $_curCellSize == 100 ? 'selected' : '' }}>Besar</option>
                    </select>
                </div>
            </div>

            <div id="tool-status" class="text-xs text-gray-400">
                Mode: <span class="font-semibold text-gray-600">Pilih</span>
            </div>
        </div>

        <div class="flex flex-col lg:flex-row">
            {{-- Grid Editor --}}
            <div class="flex-1 p-6 overflow-x-auto">
                <div id="editor-container" class="min-h-[400px] bg-gray-50/50 rounded-2xl border-2 border-dashed border-gray-200 flex items-center justify-center p-8">
                    <div id="grid-placeholder" class="text-center text-gray-400">
                        <svg class="w-12 h-12 mx-auto mb-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"/>
                        </svg>
                        <p class="text-sm font-medium">Atur layout dengan menempatkan stand dan jalan</p>
                        <p class="text-xs mt-1">Pilih stand dari sidebar lalu klik grid, atau gunakan tool Path</p>
                    </div>
                    <div id="grid-editor" class="hidden"></div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="w-full lg:w-72 border-t lg:border-t-0 lg:border-l border-gray-100 bg-gray-50/30">
                <div class="p-4 border-b border-gray-100">
                    <h3 class="font-bold text-gray-700 text-sm flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/>
                        </svg>
                        Stand Tersedia
                    </h3>
                    <p class="text-[10px] text-gray-400 mt-0.5">Klik stand lalu klik grid untuk menempatkan</p>
                </div>
                <div class="p-4 overflow-y-auto max-h-[500px]" id="stands-sidebar">
                    {{-- Will be populated by JS --}}
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes modalFadeIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
.animate-modal { animation: modalFadeIn 0.2s ease-out; }
.grid-cell { transition: all 0.15s ease; }
.grid-cell:hover { z-index: 10; }
.grid-cell.path { background-color: #9ca3af; border-color: #6b7280; }
.grid-cell.stand { z-index: 5; }
.grid-cell.stand:hover { transform: scale(1.05); }
.grid-cell.selected { outline: 3px solid #3b82f6; outline-offset: -2px; }
.sidebar-stand { transition: all 0.15s ease; }
.sidebar-stand:hover { transform: translateX(-2px); }
.sidebar-stand.active { background-color: #dbeafe; border-color: #3b82f6; }
</style>

@php
    $_cellsRaw = $event->layoutConfig('cells');
    $_cellsJson = (!empty($_cellsRaw) && is_array($_cellsRaw)) ? json_encode($_cellsRaw) : '{}';
    $_standsArr = $event->stands->map(fn($s) => [
        'id' => $s->id,
        'nomor' => $s->nomor,
        'status' => $s->status,
    ])->values()->all();
@endphp

<script>
const eventId = {{ $event->id }};
const standsData = @json($_standsArr);

// State
let state = {
    tool: 'select',
    cols: {{ $event->layoutConfig('cols') ?? 10 }},
    rows: {{ $event->layoutConfig('rows') ?? 10 }},
    cellSize: {{ $event->layoutConfig('cellSize') ?? 80 }},
    cells: JSON.parse('{!! $_cellsJson !!}'),
    selectedStandId: null,
    isDrawing: false,
};

function initEditor() {
    renderSidebar();
    renderGrid();
    updateToolStatus();
}

// ─── Sidebar ──────────────────────────────────────────────────────────────────
function renderSidebar() {
    const placedIds = getPlacedStandIds();
    const unplaced = standsData.filter(s => !placedIds.includes(s.id));

    const container = document.getElementById('stands-sidebar');
    if (unplaced.length === 0) {
        container.innerHTML = `
            <div class="text-center py-8 text-gray-400">
                <svg class="w-10 h-10 mx-auto mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-xs font-medium">Semua stand sudah ditempatkan</p>
            </div>`;
        return;
    }

    container.innerHTML = unplaced.map(stand => `
        <div class="sidebar-stand cursor-pointer mb-2 p-3 rounded-xl border-2 border-gray-200 bg-white flex items-center gap-3 hover:border-emerald-300 hover:shadow-sm transition-all ${state.selectedStandId === stand.id ? 'active border-blue-400 bg-blue-50' : ''}"
             data-stand-id="${stand.id}"
             onclick="selectStandFromSidebar(${stand.id})">
            <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center font-bold text-sm text-gray-600 border border-gray-200">
                ${stand.nomor}
            </div>
            <div>
                <p class="font-semibold text-gray-700 text-sm">${stand.nomor}</p>
                <p class="text-[10px] text-gray-400 capitalize">${stand.status}</p>
            </div>
        </div>
    `).join('');
}

function selectStandFromSidebar(id) {
    if (state.selectedStandId === id) {
        state.selectedStandId = null;
    } else {
        state.selectedStandId = id;
    }
    renderSidebar();
    document.querySelectorAll('.grid-cell.stand').forEach(el => el.classList.remove('selected'));
}

// ─── Grid ─────────────────────────────────────────────────────────────────────
function renderGrid() {
    const container = document.getElementById('grid-editor');
    const placeholder = document.getElementById('grid-placeholder');
    const gridEditor = document.getElementById('grid-editor');

    container.classList.remove('hidden');
    placeholder.classList.add('hidden');

    const { cols, rows, cellSize, cells } = state;

    container.innerHTML = '';
    container.style.display = 'grid';
    container.style.gridTemplateColumns = `repeat(${cols}, ${cellSize}px)`;
    container.style.gridTemplateRows = `repeat(${rows}, ${cellSize}px)`;
    container.style.gap = '0';
    container.style.justifyContent = 'center';

    for (let r = 0; r < rows; r++) {
        for (let c = 0; c < cols; c++) {
            const key = r + '-' + c;
            const cell = cells[key];
            const div = document.createElement('div');

            div.className = 'grid-cell relative flex items-center justify-center';
            div.style.width = cellSize + 'px';
            div.style.height = cellSize + 'px';
            div.dataset.row = r;
            div.dataset.col = c;

            if (cell && cell.type === 'stand') {
                const stand = standsData.find(s => s.id === cell.stand_id);
                div.classList.add('stand', 'cursor-pointer');
                div.innerHTML = `
                    <div class="w-full h-full rounded-lg flex flex-col items-center justify-center font-bold text-xs border-2 shadow-sm
                        ${stand && stand.status === 'terisi' ? 'bg-emerald-100 text-emerald-700 border-emerald-300' : ''}
                        ${stand && stand.status === 'kosong' ? 'bg-gray-100 text-gray-600 border-gray-200' : ''}
                        ${stand && stand.status === 'dipesan' ? 'bg-amber-100 text-amber-700 border-amber-300' : ''}">
                        ${stand ? stand.nomor : '?'}
                    </div>
                    <button onclick="event.stopPropagation(); removeStandFromGrid(${r}, ${c})"
                        class="absolute -top-1.5 -right-1.5 w-5 h-5 bg-red-500 text-white rounded-full flex items-center justify-center shadow-md opacity-0 hover:opacity-100 transition-all text-xs font-bold"
                        title="Hapus stand">x</button>
                `;
                div.onclick = () => {
                    if (state.tool === 'erase') removeStandFromGrid(r, c);
                    else if (state.tool === 'path') togglePathCell(r, c);
                };
            } else if (cell && cell.type === 'path') {
                div.classList.add('path');
                div.style.backgroundColor = '#9ca3af';
                div.style.border = '1px solid #6b7280';
                div.onclick = () => {
                    if (state.tool === 'erase') togglePathCell(r, c);
                };
                div.innerHTML = '<div class="absolute inset-0 opacity-10 bg-[url(\'https://www.transparenttextures.com/patterns/asphalt-light.png\')]"></div>';
            } else {
                div.style.backgroundColor = '#f9fafb';
                div.style.border = '1px dashed #e5e7eb';
                div.onclick = () => {
                    if (state.tool === 'select' && state.selectedStandId) {
                        placeStand(r, c, state.selectedStandId);
                    } else if (state.tool === 'path') {
                        togglePathCell(r, c);
                    }
                };
            }

            // Drag enter for path painting
            if (state.tool === 'path') {
                div.onmouseenter = () => {
                    if (state.isDrawing) togglePathCell(r, c);
                };
            }

            container.appendChild(div);
        }
    }

    // Grid mousedown/mousemove/mouseup for path drawing
    container.onmousedown = (e) => {
        if (state.tool === 'path') {
            state.isDrawing = true;
            const cell = e.target.closest('.grid-cell');
            if (cell) {
                const r = parseInt(cell.dataset.row);
                const c = parseInt(cell.dataset.col);
                togglePathCell(r, c);
            }
        }
    };
    container.onmouseup = () => { state.isDrawing = false; };
    container.onmouseleave = () => { state.isDrawing = false; };
}

function getPlacedStandIds() {
    const ids = [];
    for (const key in state.cells) {
        if (state.cells[key].type === 'stand') {
            ids.push(state.cells[key].stand_id);
        }
    }
    return ids;
}

function placeStand(row, col, standId) {
    const key = row + '-' + col;
    if (state.cells[key]) return; // cell already occupied

    state.cells[key] = { type: 'stand', stand_id: standId };
    state.selectedStandId = null;
    renderGrid();
    renderSidebar();
}

function removeStandFromGrid(row, col) {
    const key = row + '-' + col;
    delete state.cells[key];
    renderGrid();
    renderSidebar();
}

function togglePathCell(row, col) {
    const key = row + '-' + col;
    if (state.cells[key]) {
        if (state.cells[key].type === 'path') {
            delete state.cells[key];
        } else if (state.cells[key].type === 'stand' && state.tool === 'erase') {
            delete state.cells[key];
            renderSidebar();
        }
    } else {
        state.cells[key] = { type: 'path' };
    }
    renderGrid();
}

// ─── Tools ────────────────────────────────────────────────────────────────────
function setTool(tool) {
    state.tool = tool;
    state.selectedStandId = null;
    state.isDrawing = false;

    document.querySelectorAll('.tool-btn').forEach(btn => {
        btn.classList.remove('bg-emerald-100', 'text-emerald-700');
        btn.classList.add('text-gray-500', 'hover:text-gray-700');
    });

    const btn = document.getElementById('tool-' + tool);
    if (btn) {
        btn.classList.remove('text-gray-500', 'hover:text-gray-700');
        btn.classList.add('bg-emerald-100', 'text-emerald-700');
    }

    renderSidebar();
    updateToolStatus();
}

function updateToolStatus() {
    const status = document.getElementById('tool-status');
    const labels = { select: 'Pilih & letakkan stand', path: 'Gambar jalan (klik cell)', erase: 'Hapus stand/path' };
    status.innerHTML = `Mode: <span class="font-semibold text-gray-600">${labels[state.tool] || state.tool}</span>`;
}

// ─── Grid Resize ──────────────────────────────────────────────────────────────
function resizeGrid() {
    const newCols = parseInt(document.getElementById('grid-cols').value);
    const newRows = parseInt(document.getElementById('grid-rows').value);

    if (newCols < 3 || newCols > 50 || newRows < 3 || newRows > 50) {
        alert('Ukuran grid: minimal 3, maksimal 50.');
        return;
    }

    const newCellSize = parseInt(document.getElementById('cell-size').value);

    // Remove cells that are outside the new grid
    const newCells = {};
    for (const key in state.cells) {
        const [r, c] = key.split('-').map(Number);
        if (r < newRows && c < newCols) {
            newCells[key] = state.cells[key];
        }
    }

    state.cols = newCols;
    state.rows = newRows;
    state.cellSize = newCellSize;
    state.cells = newCells;

    renderGrid();
}

// ─── Save ─────────────────────────────────────────────────────────────────────
function saveLayout() {
    const btn = document.querySelector('button[onclick="saveLayout()"]');
    if (!btn) return;
    btn.disabled = true;
    btn.innerHTML = '<svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none" stroke-dasharray="32" stroke-dashoffset="32"/></svg> Menyimpan...';

    const data = {
        cols: state.cols,
        rows: state.rows,
        cellSize: state.cellSize,
        cells: state.cells,
    };

    fetch('{{ route('admin.event.layout.save', $event) }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
        },
        body: JSON.stringify(data),
    })
    .then(async res => {
        const result = await res.json();
        if (res.ok && result.success) {
            const flash = document.getElementById('flash-success');
            flash.classList.remove('hidden');
            setTimeout(() => flash.classList.add('hidden'), 3000);
        } else {
            alert('Gagal menyimpan: ' + (result.message || 'Error tidak diketahui'));
        }
    })
    .catch(err => {
        alert('Terjadi kesalahan koneksi.');
        console.error(err);
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Simpan Layout';
    });
}

// ─── Init on Load ─────────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', initEditor);
</script>

@endsection
