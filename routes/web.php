<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\LayoutController;
use App\Http\Controllers\AuthController;
use App\Models\Event;
use App\Models\Produk;
use Illuminate\Support\Facades\Route;

// ─── Public routes ───────────────────────────────────────────────────────────
Route::get('/', function () {
    $events  = Event::where('status', 'akan_datang')->orderBy('tanggal_mulai')->take(3)->get();
    $produks = Produk::with('user')->take(8)->get();
    return view('home.index', compact('events', 'produks'));
})->name('home');

Route::get('/katalog', function (\Illuminate\Http\Request $request) {
    $query = Produk::with('user');

    if ($request->has('user')) {
        $query->where('user_id', $request->user);
    }

    if ($search = $request->search) {
        $query->where(function ($q) use ($search) {
            $q->where('nama', 'like', "%{$search}%")
              ->orWhere('deskripsi', 'like', "%{$search}%");
        });
    }

    if ($request->has('kategori')) {
        $query->whereIn('kategori', (array) $request->kategori);
    }

    if ($hargaMin = $request->harga_min) {
        $query->where('harga', '>=', (int) $hargaMin);
    }

    if ($hargaMax = $request->harga_max) {
        $query->where('harga', '<=', (int) $hargaMax);
    }

    switch ($request->sort) {
        case 'harga_tertinggi': $query->orderBy('harga', 'desc'); break;
        case 'harga_terendah':  $query->orderBy('harga', 'asc');  break;
        case 'terlaris':        $query->orderBy('terjual', 'desc'); break;
        default:                $query->latest();
    }

    $produks = $query->paginate(12)->withQueryString();
    return view('katalog.index', compact('produks'));
})->name('katalog');

Route::get('/event', function () {
    $events = Event::orderBy('tanggal_mulai', 'desc')->get();
    return view('event.index', compact('events'));
})->name('event');

Route::get('/event/{event}', function (\App\Models\Event $event) {
    $event->load(['stands.penyewa.user.produks']);
    return view('event.show', compact('event'));
})->name('event.show');

// ─── Auth routes ─────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ─── Admin routes ─────────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Anggota
    Route::get('/anggota',                            [AdminController::class, 'anggotaIndex'])->name('anggota');
    Route::get('/anggota/verifikasi',                 [AdminController::class, 'anggotaVerifikasi'])->name('anggota.verifikasi');
    Route::get('/anggota/{user}',                     [AdminController::class, 'anggotaShow'])->name('anggota.show');
    Route::put('/anggota/{user}',                     [AdminController::class, 'anggotaUpdate'])->name('anggota.update');
    Route::delete('/anggota/{user}',                  [AdminController::class, 'anggotaDestroy'])->name('anggota.destroy');
    Route::post('/anggota/{user}/approve',            [AdminController::class, 'anggotaApprove'])->name('anggota.approve');
    Route::post('/anggota/{user}/tolak',              [AdminController::class, 'anggotaTolak'])->name('anggota.tolak');

    // Event
    Route::get('/event',                              [AdminController::class, 'eventIndex'])->name('event');
    Route::post('/event',                             [AdminController::class, 'eventStore'])->name('event.store');
    Route::put('/event/{event}',                      [AdminController::class, 'eventUpdate'])->name('event.update');

    // Layout (must be before stand routes to avoid conflict)
    Route::get('/event/{event}/layout',               [LayoutController::class, 'layoutIndex'])->name('event.layout');
    Route::post('/event/{event}/layout',              [LayoutController::class, 'layoutSave'])->name('event.layout.save');
    Route::post('/event/{event}/layout/reset',        [LayoutController::class, 'layoutReset'])->name('event.layout.reset');
    Route::get('/event/{event}/layout/data',          [LayoutController::class, 'layoutData'])->name('event.layout.data');

    // Stand
    Route::get('/stand',                              [AdminController::class, 'standIndex'])->name('stand');
    Route::get('/stand/verifikasi',                   [AdminController::class, 'standVerifikasi'])->name('stand.verifikasi');
    Route::post('/stand',                             [AdminController::class, 'standStore'])->name('stand.store');
    Route::patch('/stand/{stand}/posisi',             [AdminController::class, 'standUpdatePosisi'])->name('stand.posisi');
    Route::delete('/stand/{stand}',                   [AdminController::class, 'standDestroy'])->name('stand.destroy');
    Route::post('/stand/sewa/{sewaStand}/konfirmasi', [AdminController::class, 'standKonfirmasi'])->name('stand.konfirmasi');
    Route::post('/stand/sewa/{sewaStand}/tolak',      [AdminController::class, 'standTolak'])->name('stand.tolak');

    // Pinjaman
    Route::get('/pinjaman',                           [AdminController::class, 'pinjamanIndex'])->name('pinjaman');
    Route::post('/pinjaman/{pinjaman}/setujui',       [AdminController::class, 'pinjamanSetujui'])->name('pinjaman.setujui');
    Route::post('/pinjaman/{pinjaman}/tolak',         [AdminController::class, 'pinjamanTolak'])->name('pinjaman.tolak');

    // Admin Manages Member's Products directly
    Route::post('/produk/{produk}/update', function (\Illuminate\Http\Request $request, \App\Models\Produk $produk) {
        $request->validate([
            'nama'      => 'required|string|max:255',
            'harga'     => 'required|numeric|min:0',
            'stok'      => 'required|integer|min:0',
            'kategori'  => 'required|string',
            'deskripsi' => 'nullable|string',
            'foto'      => 'nullable|image',
        ]);
        $data = $request->only('nama', 'harga', 'stok', 'kategori', 'deskripsi');
        if ($request->hasFile('foto')) {
            if ($produk->foto) \Illuminate\Support\Facades\Storage::disk('public')->delete($produk->foto);
            $data['foto'] = $request->file('foto')->store('produk', 'public');
        }
        $produk->update($data);
        return back()->with('success', 'Produk anggota berhasil diperbarui oleh admin.');
    })->name('produk.update');

    Route::delete('/produk/{produk}', function (\App\Models\Produk $produk) {
        if ($produk->foto) \Illuminate\Support\Facades\Storage::disk('public')->delete($produk->foto);
        $produk->delete();
        return back()->with('success', 'Produk anggota berhasil dihapus oleh admin.');
    })->name('produk.destroy');
});

// ─── Pedagang routes ──────────────────────────────────────────────────────────
Route::prefix('pedagang')->name('pedagang.')->middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        $user = \Illuminate\Support\Facades\Auth::user();
        $totalProduk = $user->produks()->count();
        
        $sewaAktif = $user->sewaStands()
            ->where('status_pembayaran', 'lunas')
            ->whereHas('stand', function($q) {
                $q->where('status', 'terisi');
            })->with('stand.event')->first();

        $totalSewa = $user->sewaStands()->count();
        $pinjamanPending = $user->pinjamans()->where('status', 'pending')->sum('jumlah');
        $pinjamanDisetujui = $user->pinjamans()->where('status', 'disetujui')->sum('jumlah');

        $riwayat = collect()
            ->merge($user->sewaStands()->with(['stand', 'event'])->get()->map(fn($s) => [
                'type' => 'sewa',
                'label' => 'Pemesanan Stand ' . ($s->stand->nomor ?? ''),
                'deskripsi' => 'Stand di event ' . ($s->event->nama ?? ''),
                'waktu' => $s->created_at,
                'icon' => 'stand',
            ]))
            ->merge($user->produks()->get()->map(fn($p) => [
                'type' => 'produk',
                'label' => 'Produk ' . $p->nama,
                'deskripsi' => 'Produk baru ditambahkan ke toko',
                'waktu' => $p->created_at,
                'icon' => 'produk',
            ]))
            ->merge($user->pinjamans()->get()->map(fn($p) => [
                'type' => 'pinjaman',
                'label' => 'Pengajuan Pinjaman',
                'deskripsi' => 'Rp ' . number_format($p->jumlah, 0, ',', '.') . ' - ' . ucfirst($p->status),
                'waktu' => $p->created_at,
                'icon' => 'pinjaman',
            ]))
            ->sortByDesc('waktu')
            ->take(5)
            ->values();

        return view('pedagang.dashboard.index', compact(
            'user', 'totalProduk', 'sewaAktif', 'totalSewa',
            'pinjamanPending', 'pinjamanDisetujui', 'riwayat'
        ));
    })->name('dashboard');

    Route::get('/profil', function () {
        $user = \Illuminate\Support\Facades\Auth::user();
        return view('pedagang.profil.index', compact('user'));
    })->name('profil');

    Route::post('/profil', function (\Illuminate\Http\Request $request) {
        $user = \Illuminate\Support\Facades\Auth::user();

        $request->validate([
            'nama_toko'      => 'nullable|string|max:255',
            'name'           => 'sometimes|required|string|max:255',
            'deskripsi'      => 'nullable|string',
            'kategori_usaha' => 'nullable|string|max:255',
            'tahun_berdiri'  => 'nullable|integer|min:1900|max:' . (date('Y')),
            'alamat'         => 'nullable|string',
            'telepon'        => 'nullable|string|max:20',
            'instagram'      => 'nullable|string|max:255',
        ]);

        $user->update($request->only([
            'nama_toko', 'name', 'deskripsi', 'kategori_usaha',
            'tahun_berdiri', 'alamat', 'telepon', 'instagram',
        ]));

        if ($request->hasFile('foto_profil')) {
            $request->validate(['foto_profil' => 'image|mimes:jpeg,png,jpg|max:2048']);
            if ($user->foto_profil) \Illuminate\Support\Facades\Storage::disk('public')->delete($user->foto_profil);
            $user->foto_profil = $request->file('foto_profil')->store('foto_profil', 'public');
            $user->save();
        }

        return back()->with('success', 'Profil usaha berhasil diperbarui.');
    })->name('profil.update');

    Route::get('/produk', function () {
        $user = \Illuminate\Support\Facades\Auth::user();
        $produkPedagang = $user->produks()->orderBy('created_at', 'desc')->get();
        return view('pedagang.produk.index', compact('produkPedagang'));
    })->name('produk');

    Route::post('/produk', function (\Illuminate\Http\Request $request) {
        $request->validate([
            'nama'      => 'required|string|max:255',
            'harga'     => 'required|numeric|min:0',
            'stok'      => 'required|integer|min:0',
            'kategori'  => 'required|string',
            'deskripsi' => 'nullable|string',
            'foto'      => 'nullable|image|max:2048',
        ]);

        $data = $request->only('nama', 'harga', 'stok', 'kategori', 'deskripsi');
        $data['user_id'] = \Illuminate\Support\Facades\Auth::id();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('produk', 'public');
        }

        \App\Models\Produk::create($data);
        return back()->with('success', 'Produk berhasil ditambahkan.');
    })->name('produk.store');

    Route::post('/produk/{produk}/update', function (\Illuminate\Http\Request $request, \App\Models\Produk $produk) {
        if ($produk->user_id !== \Illuminate\Support\Facades\Auth::id()) abort(403);
        
        $request->validate([
            'nama'      => 'required|string|max:255',
            'harga'     => 'required|numeric|min:0',
            'stok'      => 'required|integer|min:0',
            'kategori'  => 'required|string',
            'deskripsi' => 'nullable|string',
            'foto'      => 'nullable|image',
        ]);

        $data = $request->only('nama', 'harga', 'stok', 'kategori', 'deskripsi');

        if ($request->hasFile('foto')) {
            if ($produk->foto) \Illuminate\Support\Facades\Storage::disk('public')->delete($produk->foto);
            $data['foto'] = $request->file('foto')->store('produk', 'public');
        }

        $produk->update($data);
        return back()->with('success', 'Produk berhasil diperbarui.');
    })->name('produk.update');

    Route::delete('/produk/{produk}', function (\App\Models\Produk $produk) {
        if ($produk->user_id !== \Illuminate\Support\Facades\Auth::id()) abort(403);
        if ($produk->foto) \Illuminate\Support\Facades\Storage::disk('public')->delete($produk->foto);
        $produk->delete();
        return back()->with('success', 'Produk berhasil dihapus.');
    })->name('produk.destroy');

    Route::get('/sewa-stand', function () {
        $events = \App\Models\Event::with(['stands'])->orderBy('tanggal_mulai', 'desc')->get();
        $sewaStands = \Illuminate\Support\Facades\Auth::user()->sewaStands()->with(['stand', 'event'])->orderBy('created_at', 'desc')->get();
        return view('pedagang.sewa-stand.index', compact('events', 'sewaStands'));
    })->name('sewa-stand');

    Route::get('/stand-saya', function () {
        $user = \Illuminate\Support\Facades\Auth::user();
        $sewaStands = $user->sewaStands()
            ->with(['stand', 'event.stands'])
            ->orderBy('created_at', 'desc')
            ->get();
        return view('pedagang.stand-saya.index', compact('user', 'sewaStands'));
    })->name('stand-saya');

    Route::post('/sewa-stand', function (\Illuminate\Http\Request $request) {
        $request->validate([
            'event_id'    => 'required|exists:events,id',
            'stand_id'    => 'required|exists:stands,id',
            'bukti_bayar' => 'required|image|max:2048',
        ]);

        $event = \App\Models\Event::findOrFail($request->event_id);
        if ($event->tanggal_selesai < now()->startOfDay()) {
            return back()->with('error', 'Tidak dapat memesan stand untuk event yang sudah selesai.');
        }

        $stand = \App\Models\Stand::findOrFail($request->stand_id);
        if ($stand->status !== 'kosong') {
            return back()->with('error', 'Stand sudah tidak tersedia.');
        }

        $path = $request->file('bukti_bayar')->store('bukti_pembayaran', 'public');

        \App\Models\SewaStand::create([
            'user_id'           => \Illuminate\Support\Facades\Auth::id(),
            'event_id'          => $request->event_id,
            'stand_id'          => $request->stand_id,
            'tanggal_pesan'     => now(),
            'jumlah_bayar'      => $stand->event->harga_stand,
            'status_pembayaran' => 'menunggu_konfirmasi',
            'bukti_bayar'       => $path,
        ]);

        $stand->update(['status' => 'dipesan']);

        return back()->with('success', 'Pemesanan stand berhasil dikirim. Menunggu konfirmasi admin.');
    })->name('sewa-stand.store');

    Route::get('/pinjaman', function () {
        $user = \Illuminate\Support\Facades\Auth::user();
        $riwayatPinjaman = $user->pinjamans()->orderBy('created_at', 'desc')->get();
        return view('pedagang.pinjaman.index', compact('riwayatPinjaman'));
    })->name('pinjaman');

    Route::post('/pinjaman', function (\Illuminate\Http\Request $request) {
        $request->validate([
            'jumlah'    => 'required|numeric|min:100000|max:10000000',
            'tenor'     => 'required|string',
            'tujuan'    => 'required|string',
            'deskripsi' => 'required|string',
        ]);

        $tenorBulan = match ($request->tenor) {
            '3 Bulan'  => 3,
            '6 Bulan'  => 6,
            '12 Bulan' => 12,
            default    => 12,
        };

        \App\Models\Pinjaman::create([
            'user_id'           => \Illuminate\Support\Facades\Auth::id(),
            'jumlah'            => $request->jumlah,
            'tenor'             => $request->tenor,
            'tenor_bulan'       => $tenorBulan,
            'tujuan'            => $request->tujuan . "\n\n" . $request->deskripsi,
            'status'            => 'pending',
            'tanggal_pengajuan' => now(),
        ]);

        return back()->with('success', 'Pinjaman berhasil diajukan. Menunggu verifikasi admin.');
    })->name('pinjaman.store');
});
