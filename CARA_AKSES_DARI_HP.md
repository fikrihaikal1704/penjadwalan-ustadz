# Cara Mengakses Web dari HP (Dengan Tampilan yang Benar)

## Masalah:
Ketika diakses dari HP, tampilan terlihat aneh karena CSS/JavaScript tidak ter-load.

## Solusi:

### **Opsi 1: Build Assets Terlebih Dahulu (REKOMENDASI - Lebih Mudah)**

1. **Build assets untuk production:**
   ```bash
   npm run build
   ```

2. **Jalankan server Laravel:**
   ```bash
   php artisan serve --host=0.0.0.0 --port=8000
   ```
   Atau double-click file: `START_SERVER_NETWORK.bat`

3. **Akses dari HP:**
   ```
   http://192.168.1.11:8000
   ```

**Catatan:** Setiap kali Anda mengubah CSS/JS, harus build lagi dengan `npm run build`

---

### **Opsi 2: Jalankan Vite Dev Server (Untuk Development)**

1. **Jalankan Laravel Server:**
   ```bash
   php artisan serve --host=0.0.0.0 --port=8000
   ```

2. **Jalankan Vite Dev Server (di terminal terpisah):**
   ```bash
   npm run dev -- --host 0.0.0.0
   ```

3. **Atau gunakan file batch:**
   Double-click: `START_SERVER_WITH_VITE.bat`

4. **Akses dari HP:**
   ```
   http://192.168.1.11:8000
   ```

**Catatan:** Vite dev server akan auto-reload saat ada perubahan CSS/JS, tapi perlu 2 terminal/jendela terbuka.

---

## Setelah Build, Refresh HP:

1. Di Chrome HP, tekan **F5** atau **refresh** (swipe down)
2. Atau tutup dan buka lagi tab
3. Atau clear cache browser (Settings → Privacy → Clear browsing data)

---

## Troubleshooting:

### CSS masih tidak ter-load setelah build:

1. **Clear cache browser HP:**
   - Chrome → Settings → Privacy → Clear browsing data
   - Pilih "Cached images and files"
   - Clear

2. **Hard refresh:**
   - Long press refresh button
   - Atau tutup browser dan buka lagi

3. **Cek apakah build assets ada:**
   - Pastikan folder `public/build/` ada
   - Pastikan file `public/build/manifest.json` ada

### Masih tidak bisa akses:

1. **Pastikan IP address benar:**
   ```bash
   ipconfig
   ```
   Cari "IPv4 Address" di bagian "Wi-Fi"

2. **Pastikan firewall tidak memblokir:**
   - Buka Windows Defender Firewall
   - Allow port 8000 dan 5173 (jika pakai Vite dev server)

3. **Pastikan HP dan komputer di Wi-Fi yang sama:**
   - HP: 192.168.1.x
   - Komputer: 192.168.1.11

---

## File Batch yang Tersedia:

1. **START_SERVER_NETWORK.bat** - Hanya Laravel server (setelah build assets)
2. **START_SERVER_WITH_VITE.bat** - Laravel + Vite dev server (untuk development)

---

## Tips:

- **Untuk testing cepat:** Gunakan Opsi 1 (build assets)
- **Untuk development aktif:** Gunakan Opsi 2 (Vite dev server)
- **Setiap perubahan CSS/JS:** Build lagi atau restart Vite dev server

