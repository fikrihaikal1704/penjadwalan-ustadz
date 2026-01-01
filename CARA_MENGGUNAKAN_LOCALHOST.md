# Cara Menggunakan Aplikasi di Localhost (Tanpa WiFi)

## Setup untuk Localhost Only

### 1. Build Assets (Hanya Sekali, atau Setelah Mengubah CSS/JS)

```bash
npm run build
```

Ini akan membuat assets production di folder `public/build/` yang bisa digunakan tanpa Vite dev server.

### 2. Jalankan Server Laravel

**Opsi A: Menggunakan File Batch (Paling Mudah)**
- Double-click file: `START_SERVER_LOCAL.bat`

**Opsi B: Manual Command**
```bash
php artisan serve
```

Server akan berjalan di:
- http://127.0.0.1:8000
- http://localhost:8000

### 3. Akses Aplikasi

Buka browser di komputer yang sama dan akses:
```
http://localhost:8000
```

atau

```
http://127.0.0.1:8000
```

## Catatan Penting

✅ **Tidak perlu Vite dev server** - Assets sudah ter-build, jadi langsung bisa digunakan

✅ **Tidak perlu jaringan WiFi** - Hanya akses dari komputer yang sama

✅ **Lebih cepat** - Tidak perlu menunggu Vite dev server

## Jika Mengubah CSS/JS

Setelah mengubah file CSS atau JavaScript, build ulang:

```bash
npm run build
```

Lalu refresh browser (F5 atau Ctrl+F5 untuk hard refresh).

## Troubleshooting

### CSS tidak ter-load?

1. **Pastikan assets sudah ter-build:**
   ```bash
   npm run build
   ```

2. **Clear cache Laravel:**
   ```bash
   php artisan optimize:clear
   ```

3. **Hard refresh browser:**
   - Tekan `Ctrl + F5` (Windows/Linux)
   - Atau `Cmd + Shift + R` (Mac)

4. **Cek apakah file assets ada:**
   - Pastikan folder `public/build/assets/` ada
   - Pastikan file `public/build/manifest.json` ada

### Server tidak bisa dijalankan?

1. **Cek apakah port 8000 sudah digunakan:**
   ```bash
   netstat -ano | findstr :8000
   ```

2. **Gunakan port lain:**
   ```bash
   php artisan serve --port=8001
   ```

3. **Stop server yang berjalan:**
   - Tekan `Ctrl + C` di terminal
   - Atau tutup terminal/jendela

## Perbedaan dengan Network Access

| Localhost (Ini) | Network Access |
|----------------|----------------|
| ✅ Hanya akses dari komputer yang sama | ✅ Bisa akses dari HP/device lain |
| ✅ Tidak perlu WiFi | ❌ Perlu WiFi (same network) |
| ✅ Lebih cepat | ❌ Lebih lambat |
| ✅ Lebih aman | ⚠️ Perlu konfigurasi firewall |
| ✅ Tidak perlu Vite dev server | ⚠️ Perlu Vite dev server (untuk dev) |

## File-file Penting

- `START_SERVER_LOCAL.bat` - File untuk menjalankan server localhost
- `public/build/` - Folder assets production
- `public/build/manifest.json` - Manifest assets

## Quick Start

1. Build assets: `npm run build`
2. Jalankan server: Double-click `START_SERVER_LOCAL.bat`
3. Buka browser: http://localhost:8000

Selesai! 🎉

