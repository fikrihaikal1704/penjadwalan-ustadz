# Cara Mengakses Aplikasi dari HP

## 📱 IP Address Anda
**Wi-Fi IP:** `192.168.1.6`

---

## 🚀 Cara 1: Menggunakan Build Assets (RECOMMENDED)

Ini adalah cara termudah dan paling stabil untuk akses dari HP.

### Langkah 1: Pastikan Assets Sudah Ter-Build
```bash
npm run build
```

### Langkah 2: Jalankan Server untuk Network
**Double-click file:** `START_SERVER_NETWORK.bat`

Atau manual:
```bash
php artisan serve --host=0.0.0.0 --port=8000
```

### Langkah 3: Akses dari HP
Buka browser di HP (Chrome, Safari, dll), ketik:
```
http://192.168.1.6:8000
```

**✅ Keuntungan:**
- Tidak perlu Vite dev server
- Lebih stabil
- CSS/JS sudah ter-compile
- Cocok untuk testing di HP

---

## 🚀 Cara 2: Menggunakan Vite Dev Server (Development)

Jika Anda sedang development dan ingin hot-reload dari HP.

### Langkah 1: Jalankan Server + Vite
**Double-click file:** `START_SERVER_WITH_VITE.bat`

Atau manual (2 terminal):
```bash
# Terminal 1
php artisan serve --host=0.0.0.0 --port=8000

# Terminal 2
npm run dev -- --host 0.0.0.0
```

### Langkah 2: Akses dari HP
```
http://192.168.1.6:8000
```

**⚠️ Catatan:**
- Vite dev server harus berjalan
- Perlu 2 terminal/jendela
- Lebih lambat karena hot-reload

---

## ✅ Checklist Sebelum Akses dari HP

1. **✅ HP dan Komputer Terhubung ke Wi-Fi yang Sama**
   - HP: harus di network `192.168.1.x`
   - Komputer: `192.168.1.6`

2. **✅ Firewall Windows Dibuka**
   - Lihat bagian "Buka Firewall" di bawah

3. **✅ Server Berjalan dengan `--host=0.0.0.0`**
   - Jangan gunakan `php artisan serve` saja
   - Harus: `php artisan serve --host=0.0.0.0 --port=8000`

---

## 🔥 Buka Firewall Windows (PENTING!)

Jika tidak bisa akses dari HP, kemungkinan firewall memblokir.

### Cara 1: Via Windows Defender Firewall (RECOMMENDED)

1. **Buka Windows Defender Firewall:**
   - Tekan `Windows + R`
   - Ketik: `wf.msc`
   - Tekan Enter

2. **Buat Inbound Rule:**
   - Klik "Inbound Rules" di panel kiri
   - Klik "New Rule..." di panel kanan
   - Pilih "Port" → Next
   - Pilih "TCP" → Next
   - Pilih "Specific local ports" → Ketik: `8000` → Next
   - Pilih "Allow the connection" → Next
   - Centang semua (Domain, Private, Public) → Next
   - Nama: "Laravel Development Server" → Finish

3. **Buat Outbound Rule (sama seperti di atas):**
   - Klik "Outbound Rules" → "New Rule..."
   - Ikuti langkah yang sama

### Cara 2: Via PowerShell (Cepat)

Buka PowerShell sebagai Administrator, lalu jalankan:
```powershell
New-NetFirewallRule -DisplayName "Laravel Dev Server" -Direction Inbound -LocalPort 8000 -Protocol TCP -Action Allow
New-NetFirewallRule -DisplayName "Laravel Dev Server" -Direction Outbound -LocalPort 8000 -Protocol TCP -Action Allow
```

### Cara 3: Matikan Firewall Sementara (TIDAK DISARANKAN)

Hanya untuk testing:
- Control Panel → System and Security → Windows Defender Firewall
- Turn Windows Defender Firewall on or off
- Matikan untuk Private network (sementara)

---

## 🔍 Troubleshooting

### ❌ Tidak Bisa Akses dari HP

1. **Cek IP Address:**
   ```bash
   ipconfig
   ```
   Pastikan IP Wi-Fi masih `192.168.1.6`

2. **Cek Server Berjalan:**
   - Pastikan terminal menunjukkan: "Laravel development server started"
   - Pastikan tidak ada error

3. **Cek Firewall:**
   - Pastikan sudah buka port 8000 (lihat di atas)

4. **Cek Network:**
   - Pastikan HP dan komputer di Wi-Fi yang sama
   - Coba ping dari HP: buka terminal di HP, ketik: `ping 192.168.1.6`

5. **Cek Port Tidak Terpakai:**
   ```bash
   netstat -ano | findstr :8000
   ```
   Jika ada proses lain, stop dulu atau gunakan port lain

### ❌ CSS/JS Tidak Ter-Load di HP

1. **Pastikan Assets Ter-Build:**
   ```bash
   npm run build
   ```

2. **Clear Cache Browser di HP:**
   - Chrome: Settings → Privacy → Clear browsing data
   - Atau buka dalam incognito mode

3. **Cek Console Browser di HP:**
   - Buka Developer Tools (jika tersedia)
   - Lihat tab "Console" untuk error
   - Lihat tab "Network" untuk cek apakah CSS/JS ter-load

### ❌ Design Hancur di HP

1. **Hard Refresh:**
   - Chrome: Long press refresh button → "Hard Reload"
   - Atau clear cache browser

2. **Rebuild Assets:**
   ```bash
   npm run build
   php artisan optimize:clear
   ```

3. **Cek File Build:**
   - Pastikan `public/build/assets/` ada
   - Pastikan `public/build/manifest.json` ada

---

## 📝 Catatan Penting

### IP Address Bisa Berubah
Jika IP address berubah (misalnya setelah restart router), cek lagi dengan:
```bash
ipconfig
```
Cari "IPv4 Address" di bagian "Wireless LAN adapter Wi-Fi"

### Update IP di File Batch
Jika IP berubah, edit file `START_SERVER_NETWORK.bat` dan ganti IP di dalamnya.

### Untuk Production
Jangan gunakan `php artisan serve` untuk production. Gunakan web server seperti Nginx atau Apache.

---

## ✅ Quick Start (Copy-Paste)

```bash
# 1. Build assets
npm run build

# 2. Jalankan server
php artisan serve --host=0.0.0.0 --port=8000

# 3. Akses dari HP
# http://192.168.1.6:8000
```

---

**Selamat! Aplikasi Anda sekarang bisa diakses dari HP! 📱**








