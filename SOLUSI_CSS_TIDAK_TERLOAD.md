# Solusi CSS Tidak Ter-Load di HP

## Masalah
CSS tidak ter-load dengan benar saat mengakses aplikasi dari HP (mobile device), menyebabkan tampilan rusak/hancur.

## Penyebab
1. **Vite dev server tidak berjalan** - Saat development, Vite dev server harus berjalan untuk serve assets
2. **Assets belum di-build** - Untuk production, assets harus di-build terlebih dahulu
3. **Cache browser** - Browser mungkin masih menyimpan cache lama
4. **Network access** - Vite dev server harus bisa diakses dari network

## Solusi

### 1. Build Assets untuk Production (RECOMMENDED)

```bash
npm run build
```

Ini akan membuat assets production di folder `public/build/` yang bisa diakses langsung tanpa Vite dev server.

**Keuntungan:**
- ✅ Tidak perlu menjalankan Vite dev server
- ✅ Assets langsung tersedia
- ✅ Lebih cepat untuk production

**Kekurangan:**
- ❌ Harus rebuild setiap kali mengubah CSS/JS

### 2. Jalankan Vite Dev Server (Untuk Development)

Jika ingin development dengan hot reload:

```bash
npm run dev
```

Atau gunakan file batch:
```bash
START_SERVER_WITH_VITE.bat
```

**Pastikan:**
- Vite dev server berjalan di port 5173
- Konfigurasi `vite.config.js` sudah benar dengan `host: '0.0.0.0'`
- Firewall mengizinkan akses ke port 5173

### 3. Clear Cache

**Di Server:**
```bash
php artisan config:clear
php artisan view:clear
php artisan cache:clear
php artisan optimize:clear
```

**Di Browser HP:**
1. Chrome: Settings → Privacy → Clear browsing data → Cached images and files
2. Atau hard refresh: Long press refresh button → "Empty cache and hard reload"

### 4. Verifikasi Assets

Pastikan file berikut ada:
- `public/build/manifest.json`
- `public/build/assets/app-*.css`
- `public/build/assets/app-*.js`

## Langkah-langkah Lengkap

### Untuk Production (Akses dari HP tanpa Vite dev server):

1. **Build assets:**
   ```bash
   npm run build
   ```

2. **Clear cache Laravel:**
   ```bash
   php artisan optimize:clear
   ```

3. **Jalankan server:**
   ```bash
   php artisan serve --host=0.0.0.0 --port=8000
   ```
   Atau gunakan:
   ```bash
   START_SERVER_NETWORK.bat
   ```

4. **Akses dari HP:**
   ```
   http://192.168.1.11:8000
   ```

5. **Clear cache browser di HP:**
   - Long press refresh button
   - Pilih "Empty cache and hard reload"

### Untuk Development (Dengan hot reload):

1. **Jalankan Vite dev server:**
   ```bash
   npm run dev
   ```

2. **Jalankan Laravel server:**
   ```bash
   php artisan serve --host=0.0.0.0 --port=8000
   ```

3. **Akses dari HP:**
   ```
   http://192.168.1.11:8000
   ```

## Troubleshooting

### CSS masih tidak ter-load?

1. **Cek console browser di HP:**
   - Buka Developer Tools (jika tersedia)
   - Lihat Network tab
   - Cek apakah file CSS/JS gagal di-load

2. **Cek file manifest:**
   ```bash
   cat public/build/manifest.json
   ```
   Pastikan file paths benar.

3. **Cek permissions:**
   ```bash
   chmod -R 755 public/build
   ```

4. **Cek APP_ENV:**
   Pastikan `APP_ENV=production` di `.env` untuk menggunakan built assets.

5. **Cek Vite config:**
   Pastikan `vite.config.js` memiliki:
   ```js
   server: {
       host: '0.0.0.0',
       port: 5173,
   }
   ```

### Assets 404 Not Found?

1. **Pastikan assets sudah di-build:**
   ```bash
   ls -la public/build/assets/
   ```

2. **Rebuild assets:**
   ```bash
   npm run build
   ```

3. **Clear cache:**
   ```bash
   php artisan optimize:clear
   ```

## File-file Penting

- `vite.config.js` - Konfigurasi Vite
- `public/build/manifest.json` - Manifest assets
- `public/build/assets/` - Folder assets production
- `resources/css/app.css` - Source CSS
- `resources/js/app.js` - Source JavaScript

## Catatan

- **Production:** Selalu gunakan `npm run build` sebelum deploy
- **Development:** Jalankan `npm run dev` untuk hot reload
- **Network access:** Pastikan firewall mengizinkan port 5173 (dev) atau 8000 (production)

## Quick Fix

Jika masih tidak berfungsi, coba:

```bash
# 1. Build assets
npm run build

# 2. Clear semua cache
php artisan optimize:clear

# 3. Restart server
php artisan serve --host=0.0.0.0 --port=8000
```

Lalu di HP, lakukan hard refresh (long press refresh → Empty cache and hard reload).

