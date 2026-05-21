# Rapikan Halaman Event & Custom Denah dari Admin

Merapikan tampilan halaman publik event detail, menyesuaikan tampilan admin stand, dan menambahkan fitur custom posisi stand di denah (sisi kiri/kanan + urutan) yang bisa diatur admin.

## Ringkasan Perubahan

Saat ini posisi stand di denah di-generate otomatis berdasarkan urutan index (genap → kiri, ganjil → kanan). Admin tidak bisa mengatur layout. Fitur baru memungkinkan admin memilih **sisi** (kiri/kanan) dan **urutan** untuk setiap stand.

---

## Open Questions

> [!IMPORTANT]
> **Konfirmasi desain denah custom:**
> Apakah cukup dengan memilih **sisi (kiri/kanan)** dan **urutan tampil** per stand? Atau butuh drag-and-drop posisi bebas (koordinat x,y)?
> 
> Saya rekomendasikan sisi+urutan dulu karena lebih sederhana dan tidak butuh JavaScript yang kompleks. Drag-and-drop bisa ditambahkan nanti.

---

## Proposed Changes

### 1. Database

#### [NEW] Migration: add `sisi` & `urutan` to stands
Tambah 2 kolom ke tabel `stands`:
- `sisi` — `enum('kiri','kanan')` default `kiri`
- `urutan` — `integer` default `0` (untuk urutan tampil dalam sisi)

---

### 2. Backend

#### [MODIFY] [Stand.php](file:///c:/laragon/www/skripsi-web/app/Models/Stand.php)
Tambah `sisi` dan `urutan` ke `$fillable`.

#### [MODIFY] [AdminController.php](file:///c:/laragon/www/skripsi-web/app/Http/Controllers/Admin/AdminController.php)
- `standStore()`: terima dan simpan `sisi` & `urutan`
- `standUpdate()` *(baru)*: endpoint untuk update posisi stand individual via AJAX (untuk fitur reorder/pindah sisi)

#### [MODIFY] [web.php](file:///c:/laragon/www/skripsi-web/routes/web.php)
Tambah route baru: `PATCH /admin/stand/{stand}/posisi` → `standUpdatePosisi`

---

### 3. Frontend — Halaman Publik

#### [MODIFY] [event/show.blade.php](file:///c:/laragon/www/skripsi-web/resources/views/event/show.blade.php)
- **Rapikan layout**: sidebar detail event lebih premium, tambah badge status, info penyelenggara
- **Denah**: gunakan `sisi` dari DB (bukan even/odd index) dan `urutan` untuk sorting

#### [MODIFY] [event/partials/stand-card.blade.php](file:///c:/laragon/www/skripsi-web/resources/views/event/partials/stand-card.blade.php)
- Perbaiki styling popup detail stand agar lebih rapi

---

### 4. Frontend — Admin

#### [MODIFY] [admin/stand/index.blade.php](file:///c:/laragon/www/skripsi-web/resources/views/admin/stand/index.blade.php)
- **Modal Tambah Stand**: tambah field `Sisi` (kiri/kanan) dan `Urutan`
- **Denah Admin**: tampilkan denah preview dengan sisi yang sesuai (bukan grid kotak biasa)
- Tombol di setiap stand di denah admin untuk **pindah sisi** (kiri↔kanan) langsung

---

## Verification Plan

### Automated
```bash
php artisan migrate
php artisan test
```

### Manual
1. Admin buka `/admin/stand` → tambah stand dengan sisi kiri/kanan
2. Cek denah admin menampilkan stand di sisi yang benar
3. Buka `/event/{id}` publik → denah menggunakan posisi dari DB
4. Klik stand → popup muncul hanya setelah diklik
