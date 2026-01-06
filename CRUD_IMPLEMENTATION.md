# Implementasi CRUD Master Data - Dokumentasi

## Ringkasan Perubahan

Implementasi CRUD lengkap untuk tabel master **masjids** dan **ustadzs** (tabel **kategoris** sudah CRUD lengkap sebelumnya).

---

## 1. Controller Updates

### MasjidController 
**File:** `app/Http/Controllers/MasjidController.php`

**Methods yang ditambahkan (Admin-only):**
- `index()` - Tampilkan daftar semua masjid (paginated)
- `create()` - Form tambah masjid baru
- `store()` - Simpan masjid baru dengan validasi input
- `edit()` - Form edit masjid yang dipilih
- `update()` - Simpan perubahan masjid dengan validasi input
- `destroy()` - Hapus masjid dan user terkaitnya

**Methods yang sudah ada (Tetap dipertahankan):**
- `dashboard()` - Dashboard masjid (user pribadi)
- `showProfile()` - Tampilkan profil masjid pribadi
- `updateProfile()` - Update profil masjid pribadi
- `ustadzs()` - Daftar ustadz
- `publicSchedule()` - Jadwal publik masjid

**Validasi Input (store/update):**
```
- nama_masjid: required, string, max:255
- alamat: required, string, max:500
- kota: required, string, max:255
- provinsi: required, string, max:255
- telepon: nullable, string, max:20
- deskripsi: nullable, string, max:1000
- foto: nullable, image, max:2048
- latitude: nullable, numeric, between:-90,90
- longitude: nullable, numeric, between:-180,180
```

### UstadzController
**File:** `app/Http/Controllers/UstadzController.php`

**Methods yang ditambahkan (Admin-only):**
- `index()` - Tampilkan daftar semua ustadz (paginated)
- `create()` - Form tambah ustadz baru
- `store()` - Simpan ustadz baru dengan validasi input
- `edit()` - Form edit ustadz yang dipilih
- `update()` - Simpan perubahan ustadz dengan validasi input
- `destroy()` - Hapus ustadz dan user terkaitnya

**Methods yang sudah ada (Tetap dipertahankan):**
- `dashboard()` - Dashboard ustadz (user pribadi)
- `showProfile()` - Tampilkan profil ustadz pribadi
- `updateProfile()` - Update profil ustadz pribadi
- `ketersediaan()` - Manajemen ketersediaan
- `jadwals()` - Daftar jadwal ustadz

**Validasi Input (store/update):**
```
- nama_lengkap: required, string, max:255
- bio: nullable, string, max:1000
- pendidikan: nullable, string, max:500
- spesialisasi_materi: nullable, string, max:500
- telepon: nullable, string, max:20
- foto: nullable, image, max:2048
```

---

## 2. Routing Updates

**File:** `routes/web.php`

**Penambahan di grup admin:**
```php
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // ... existing routes ...
    
    // Master data management
    Route::resource('kategoris', KategoriController::class);
    Route::resource('masjids', MasjidController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
    Route::resource('ustadzs', UstadzController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
});
```

**Routes yang ter-generate:**
- Admin Masjids:
  - GET `/admin/masjids` → index
  - GET `/admin/masjids/create` → create
  - POST `/admin/masjids` → store
  - GET `/admin/masjids/{masjid}/edit` → edit
  - PUT `/admin/masjids/{masjid}` → update
  - DELETE `/admin/masjids/{masjid}` → destroy

- Admin Ustadzs:
  - GET `/admin/ustadzs` → index
  - GET `/admin/ustadzs/create` → create
  - POST `/admin/ustadzs` → store
  - GET `/admin/ustadzs/{ustadz}/edit` → edit
  - PUT `/admin/ustadzs/{ustadz}` → update
  - DELETE `/admin/ustadzs/{ustadz}` → destroy

**Proteksi:** Semua routes dilindungi dengan middleware `auth` + `role:admin`

---

## 3. Blade Templates

### Admin Masjids
**Direktori:** `resources/views/admin/masjids/`

- **index.blade.php** - Daftar semua masjid dengan tabel responsif
  - Fitur: Pagination, search (persiapan), tombol edit/delete
  - Kolom: No, Nama Masjid, Alamat, Kota, Telepon, Aksi

- **create.blade.php** - Form tambah masjid baru
  - Fitur: Validasi input, file upload foto, koordinat GPS
  - Fields: Nama, Alamat, Kota, Provinsi, Telepon, Deskripsi, Foto, Lat/Long

- **edit.blade.php** - Form edit masjid
  - Fitur: Pre-filled data, validasi input, update foto
  - Fields: Sama seperti create

### Admin Ustadzs
**Direktori:** `resources/views/admin/ustadzs/`

- **index.blade.php** - Daftar semua ustadz dengan tabel responsif
  - Fitur: Pagination, search (persiapan), tombol edit/delete
  - Kolom: No, Nama Lengkap, Spesialisasi, Telepon, Aksi

- **create.blade.php** - Form tambah ustadz baru
  - Fitur: Validasi input, file upload foto
  - Fields: Nama, Bio, Pendidikan, Spesialisasi, Telepon, Foto

- **edit.blade.php** - Form edit ustadz
  - Fitur: Pre-filled data, validasi input, update foto
  - Fields: Sama seperti create

---

## 4. Fitur Penting

### Delete dengan Cascade
Saat admin menghapus masjid/ustadz:
- Data masjid/ustadz dihapus
- File foto dihapus dari storage
- User terkait dihapus (hard delete)
- Jadwal/ketersediaan terkait otomatis terhapus via foreign key

### User Creation
Saat admin membuat masjid/ustadz baru:
- Otomatis membuat user baru dengan email system
- Password temporary random
- Role sudah diset (masjid/ustadz)
- is_verified sudah diset true

### Validasi Input
- Input required fields wajib diisi
- Max length dibatasi sesuai DB schema
- File upload max 2MB, hanya image
- Koordinat GPS divalidasi range (-90 to 90 latitude, -180 to 180 longitude)

---

## 5. User Experience

### Alert Messages
- Success messages: Hijau, auto-dismiss setelah action
- Error messages: Merah, dengan detail error validasi
- Confirmation: Modal confirm sebelum delete

### Responsive Design
- Mobile-first design dengan Tailwind CSS
- Tabel responsive dengan horizontal scroll pada mobile
- Form fields grid 2-kolom pada desktop, 1-kolom pada mobile

### Navigation
- Breadcrumb dan tombol kembali di setiap halaman
- Link "Batal" untuk kembali ke list
- Tombol "Tambah" berwarna primary dengan icon

---

## 6. Keamaan

### Middleware Protection
- Semua CRUD hanya accessible untuk admin (`role:admin`)
- Harus sudah login (`auth`)
- User pribadi (masjid/ustadz) tetap punya akses ke profil mereka sendiri

### Authorization
- Controller methods tidak ada extra auth check (sudah di middleware)
- Model binding automatic dengan route `{masjid}` / `{ustadz}`

---

## 7. Testing CRUD

### Test Steps
1. Login sebagai admin
2. Navigasi ke `/admin/masjids` atau `/admin/ustadzs`
3. Klik "Tambah" dan isi form, klik simpan
4. Lihat data baru di list
5. Klik "Edit", ubah data, klik simpan
6. Klik "Hapus", konfirmasi, data terhapus

### Validation Test
1. Kosongkan field required, submit → error message
2. Isi nama dengan 300+ karakter → error max:255
3. Upload file bukan image → error image
4. Upload file > 2MB → error max:2048

---

## 8. Create Otomatis saat Registrasi

**Tetap berfungsi:**
- User registrasi role masjid → auto create Masjid profile
- User registrasi role ustadz → auto create Ustadz profile
- User pribadi bisa update profil mereka via `/masjid/profile` atau `/ustadz/profile`

**Admin juga bisa:**
- Membuat masjid/ustadz baru via admin panel
- Mereka mendapat user system dengan email temporary
- Admin/user bisa ubah email/password di kemudian hari (jika diimplementasikan)

---

## 9. File Structure Summary

```
app/Http/Controllers/
├── MasjidController.php (dengan 6 methods CRUD)
└── UstadzController.php (dengan 6 methods CRUD)

resources/views/admin/
├── masjids/
│   ├── index.blade.php
│   ├── create.blade.php
│   └── edit.blade.php
└── ustadzs/
    ├── index.blade.php
    ├── create.blade.php
    └── edit.blade.php

routes/
└── web.php (dengan resource routes untuk masjids & ustadzs)
```

---

## 10. Memenuhi Rubrik

✅ **Semua tabel master memiliki CRUD:**
- Kategoris: Create, Read, Update, Delete (sudah ada sebelumnya)
- Masjids: Create, Read, Update, Delete (baru ditambahkan)
- Ustadzs: Create, Read, Update, Delete (baru ditambahkan)

✅ **Validasi input minimal:**
- required, string, max length
- Tipe file (image)
- Ukuran file (max 2048)
- Range numerik (koordinat)

✅ **Akses dibatasi admin:**
- Semua CRUD route protected `auth` + `role:admin`

✅ **UI sederhana dan user-friendly:**
- Index dengan tabel paginated
- Create/edit form dengan error handling
- Responsive design
- Tombol action yang jelas

---

## 11. Next Steps (Opsional)

- Tambah search/filter di index table
- Tambah export data (CSV/Excel)
- Tambah bulk delete
- Tambah soft delete (sudah ada untuk users, bisa diterapkan ke masjids/ustadzs)
- Tambah activity log (siapa yang membuat/edit/hapus)
