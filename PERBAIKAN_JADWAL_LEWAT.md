# Perbaikan Filter Jadwal yang Sudah Lewat

## Masalah
Jadwal yang sudah lewat (berdasarkan tanggal + waktu) masih muncul di halaman "Jadwal Ceramah Mendatang". 
Contoh: Jadwal tanggal 6 Desember jam 12:00 masih muncul padahal sekarang sudah jam 18:00.

## Solusi
Memperbaiki logika filter jadwal agar mempertimbangkan kombinasi tanggal + waktu, bukan hanya tanggal saja.

## File yang Diperbaiki

### 1. `app/Http/Controllers/PublicController.php`

#### Method `masjidSchedule($id)`
- ✅ Memperbaiki logika pemisahan jadwal mendatang dan sudah lewat
- ✅ Menggunakan kombinasi tanggal + waktu untuk perbandingan
- ✅ Jadwal yang `tanggal + waktu <= sekarang` akan dipindahkan ke "Riwayat Jadwal"
- ✅ Jadwal yang `tanggal + waktu > sekarang` tetap di "Jadwal Ceramah Mendatang"

#### Method `index()`
- ✅ Memperbaiki filter jadwal di halaman public schedule
- ✅ Hanya menampilkan jadwal yang benar-benar belum lewat (mempertimbangkan waktu)

## Cara Kerja

1. **Ekstrak Waktu:**
   - Jika `waktu` adalah Carbon instance, ambil format `H:i:s`
   - Jika `waktu` adalah string, langsung gunakan
   - Fallback: format dari attribute

2. **Gabungkan Tanggal + Waktu:**
   - Gunakan `setTimeFromTimeString()` untuk menggabungkan tanggal dengan waktu
   - Contoh: Tanggal 2025-12-06 + Waktu 12:00:00 = 2025-12-06 12:00:00

3. **Perbandingan:**
   - Jika `jadwalDateTime > sekarang` → Masih mendatang → Tampil di "Jadwal Ceramah Mendatang"
   - Jika `jadwalDateTime <= sekarang` → Sudah lewat → Pindah ke "Riwayat Jadwal"

## Testing

Untuk test perbaikan ini:

1. Buat jadwal dengan tanggal hari ini, jam yang sudah lewat (misal: jam 12:00, sekarang jam 18:00)
2. Refresh halaman detail masjid
3. Jadwal tersebut seharusnya:
   - ❌ TIDAK muncul di "Jadwal Ceramah Mendatang"
   - ✅ MUNCUL di "Riwayat Jadwal" atau "Jadwal yang Sudah Lewat"

## Catatan

- Perbaikan ini menggunakan waktu server (Carbon::now())
- Pastikan timezone server sudah benar di file `.env`:
  ```
  APP_TIMEZONE=Asia/Jakarta
  ```

