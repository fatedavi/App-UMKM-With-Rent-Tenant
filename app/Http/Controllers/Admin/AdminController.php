<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Pinjaman;
use App\Models\SewaStand;
use App\Models\Stand;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    // Dashboard
    public function dashboard()
    {
        $totalAnggota  = User::where('role', 'pedagang')->where('status_akun', 'aktif')->count();
        $totalEvent    = Event::count();
        $totalPending  = Pinjaman::where('status', 'pending')->count();
        $menuVerifikasi= User::where('role', 'pedagang')->where('status_akun', 'menunggu_verifikasi')->count();
        
        $totalStand    = Stand::count();
        $totalTerisi   = Stand::where('status', 'terisi')->count();
        
        $totalRpPinjaman = Pinjaman::where('status', 'disetujui')->sum('jumlah');
        $pinjamanTerbaru = Pinjaman::with('user')->where('status', 'pending')->orderBy('created_at', 'desc')->take(3)->get();
        
        $pendingStand = SewaStand::where('status_pembayaran', 'menunggu_konfirmasi')->count();
        $standPendingList = SewaStand::with(['user', 'stand', 'event'])
            ->where('status_pembayaran', 'menunggu_konfirmasi')
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        $eventAkanDatang  = Event::where('status', 'akan_datang')->count();
        $eventBerlangsung = Event::where('status', 'berlangsung')->count();
        $eventSelesai     = Event::where('status', 'selesai')->count();
        $eventTerbaru     = Event::withCount('stands')->orderBy('created_at', 'desc')->take(3)->get();

        return view('admin.dashboard.index', compact(
            'totalAnggota', 'totalEvent', 'totalPending', 'menuVerifikasi',
            'totalStand', 'totalTerisi', 'totalRpPinjaman', 'pinjamanTerbaru',
            'pendingStand', 'standPendingList',
            'eventAkanDatang', 'eventBerlangsung', 'eventSelesai', 'eventTerbaru'
        ));
    }

    // ─── Anggota ────────────────────────────────────────────────────
    public function anggotaIndex()
    {
        $anggota = User::where('role', 'pedagang')
            ->orderBy('status_akun')
            ->orderBy('name')
            ->get();
        return view('admin.anggota.index', compact('anggota'));
    }

    public function anggotaVerifikasi()
    {
        $pending = User::where('role', 'pedagang')
            ->where('status_akun', 'menunggu_verifikasi')
            ->orderBy('tanggal_daftar', 'desc')
            ->get();
        return view('admin.anggota.verifikasi', compact('pending'));
    }

    public function anggotaApprove(Request $request, User $user)
    {
        $user->update(['status_akun' => 'aktif']);
        return back()->with('success', "Akun {$user->name} ({$user->nama_toko}) berhasil diverifikasi.");
    }

    public function anggotaTolak(Request $request, User $user)
    {
        $user->update(['status_akun' => 'nonaktif']);
        return back()->with('error', "Akun {$user->name} ditolak/dinonaktifkan.");
    }

    public function anggotaShow(User $user)
    {
        // Load products belonging to the merchant to display in the detail page
        $user->load('produks');
        return view('admin.anggota.show', compact('user'));
    }

    public function anggotaUpdate(Request $request, User $user)
    {
        $request->validate([
            'name'      => 'required|string|max:100',
            'nama_toko' => 'required|string|max:100',
            'email'     => 'required|email|unique:users,email,' . $user->id,
            'telepon'   => 'required|string|max:20',
            'alamat'    => 'required|string|max:255',
            'status_akun'=> 'required|in:aktif,nonaktif,menunggu_verifikasi',
        ]);

        $user->update($request->only('name', 'nama_toko', 'email', 'telepon', 'alamat', 'status_akun'));

        return back()->with('success', "Data anggota {$user->name} berhasil diperbarui.");
    }

    public function anggotaDestroy(Request $request, User $user)
    {
        $nama = $user->name;
        $user->delete();
        return redirect()->route('admin.anggota')->with('success', "Akun anggota {$nama} berhasil dihapus beserta produk-produknya.");
    }

    // ─── Event ──────────────────────────────────────────────────────
    public function eventIndex()
    {
        $events = Event::withCount('stands')->orderBy('tanggal_mulai', 'desc')->get();
        return view('admin.event.index', compact('events'));
    }

    public function eventStore(Request $request)
    {
        $request->validate([
            'nama'            => 'required|string|max:200',
            'lokasi'          => 'required|string|max:200',
            'nama_jalan'      => 'nullable|string|max:100',
            'alamat'          => 'nullable|string|max:300',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'penyelenggara'   => 'nullable|string|max:200',
            'harga_stand'     => 'required|integer|min:0',
            'deskripsi'       => 'nullable|string',
            'status'          => 'required|in:akan_datang,berlangsung,selesai',
            'poster'          => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data = $request->only([
            'nama', 'lokasi', 'nama_jalan', 'alamat', 'tanggal_mulai', 'tanggal_selesai',
            'penyelenggara', 'harga_stand', 'deskripsi', 'status',
        ]);

        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('poster', 'public');
        }

        Event::create($data);

        return redirect()->route('admin.event')->with('success', 'Event berhasil ditambahkan.');
    }

    public function eventUpdate(Request $request, Event $event)
    {
        $request->validate([
            'nama'            => 'required|string|max:200',
            'lokasi'          => 'required|string|max:200',
            'nama_jalan'      => 'nullable|string|max:100',
            'alamat'          => 'nullable|string|max:300',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'penyelenggara'   => 'nullable|string|max:200',
            'harga_stand'     => 'required|integer|min:0',
            'deskripsi'       => 'nullable|string',
            'status'          => 'required|in:akan_datang,berlangsung,selesai',
            'poster'          => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data = $request->only([
            'nama', 'lokasi', 'nama_jalan', 'alamat', 'tanggal_mulai', 'tanggal_selesai',
            'penyelenggara', 'harga_stand', 'deskripsi', 'status',
        ]);

        if ($request->hasFile('poster')) {
            if ($event->poster) {
                Storage::disk('public')->delete($event->poster);
            }
            $data['poster'] = $request->file('poster')->store('poster', 'public');
        }

        if ($request->boolean('hapus_poster') && $event->poster) {
            Storage::disk('public')->delete($event->poster);
            $data['poster'] = null;
        }

        $event->update($data);

        return back()->with('success', 'Data event berhasil diperbarui.');
    }

    // ─── Verifikasi Pesanan Stand ────────────────────────────────────
    public function standVerifikasi()
    {
        $pending = SewaStand::with(['user', 'stand', 'event'])
            ->where('status_pembayaran', 'menunggu_konfirmasi')
            ->orderBy('created_at', 'desc')
            ->get();
        return view('admin.stand.verifikasi', compact('pending'));
    }

    // ─── Stand ──────────────────────────────────────────────────────
    public function standIndex()
    {
        $events = Event::with(['stands.sewaStands.user'])->orderBy('tanggal_mulai', 'desc')->get();
        $riwayat = SewaStand::with(['user', 'stand', 'event'])
            ->orderBy('created_at', 'desc')
            ->get();
        return view('admin.stand.index', compact('events', 'riwayat'));
    }

    public function standStore(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'nomor'    => 'required|string|max:50',
            'sisi'     => 'required|in:kiri,kanan',
            'urutan'   => 'required|integer',
        ]);

        // Check if stand number exists for this event
        if (Stand::where('event_id', $request->event_id)->where('nomor', $request->nomor)->exists()) {
            return back()->with('error', 'Nomor stand sudah ada di event ini.');
        }

        Stand::create([
            'event_id' => $request->event_id,
            'nomor'    => strtoupper($request->nomor),
            'status'   => 'kosong',
            'sisi'     => $request->sisi,
            'urutan'   => $request->urutan,
        ]);

        return back()->with('success', 'Stand baru berhasil ditambahkan.');
    }

    public function standUpdatePosisi(Request $request, Stand $stand)
    {
        $request->validate([
            'sisi' => 'required|in:kiri,kanan',
            'urutan' => 'required|integer',
        ]);

        $stand->update([
            'sisi' => $request->sisi,
            'urutan' => $request->urutan,
        ]);

        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Posisi stand berhasil diperbarui.');
    }

    public function standDestroy(Request $request, Stand $stand)
    {
        if ($stand->status !== 'kosong') {
            return back()->with('error', 'Hanya stand yang berstatus kosong yang bisa dihapus.');
        }

        $stand->delete();
        return back()->with('success', 'Stand berhasil dihapus.');
    }

    public function standKonfirmasi(Request $request, SewaStand $sewaStand)
    {
        $sewaStand->update(['status_pembayaran' => 'lunas']);
        $sewaStand->stand->update(['status' => 'terisi']);
        return back()->with('success', 'Pembayaran dikonfirmasi, stand diset terisi.');
    }

    public function standTolak(Request $request, SewaStand $sewaStand)
    {
        $sewaStand->update(['status_pembayaran' => 'ditolak']);
        $sewaStand->stand->update(['status' => 'kosong']);
        return back()->with('error', 'Pemesanan stand ditolak.');
    }

    // ─── Pinjaman ───────────────────────────────────────────────────
    public function pinjamanIndex()
    {
        $pinjamans = Pinjaman::with('user')->orderBy('tanggal_pengajuan', 'desc')->get();
        return view('admin.pinjaman.index', compact('pinjamans'));
    }

    public function pinjamanSetujui(Request $request, Pinjaman $pinjaman)
    {
        $pinjaman->update(['status' => 'disetujui', 'catatan_admin' => $request->catatan]);
        return back()->with('success', 'Pinjaman disetujui.');
    }

    public function pinjamanTolak(Request $request, Pinjaman $pinjaman)
    {
        $pinjaman->update(['status' => 'ditolak', 'catatan_admin' => $request->catatan]);
        return back()->with('error', 'Pinjaman ditolak.');
    }
}
