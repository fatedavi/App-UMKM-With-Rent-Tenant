<?php

use App\Http\Controllers\Admin\AdminController;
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

    // Stand
    Route::get('/stand',                              [AdminController::class, 'standIndex'])->name('stand');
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

        $pinjamanPending = $user->pinjamans()->where('status', 'pending')->sum('jumlah');

        return view('pedagang.dashboard.index', compact('user', 'totalProduk', 'sewaAktif', 'pinjamanPending'));
    })->name('dashboard');

    Route::get('/profil', function () {
        return view('pedagang.profil.index');
    })->name('profil');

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

    Route::post('/sewa-stand', function (\Illuminate\Http\Request $request) {
        $request->validate([
            'event_id'    => 'required|exists:events,id',
            'stand_id'    => 'required|exists:stands,id',
            'bukti_bayar' => 'required|image|max:2048',
        ]);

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
});
