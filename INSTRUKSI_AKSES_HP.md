# Cara Mengakses Web dari HP

## Langkah-langkah:

### 1. Stop Server yang Berjalan (jika ada)
- Tekan `Ctrl + C` di terminal yang menjalankan `php artisan serve`

### 2. Jalankan Server untuk Network Access

**Opsi A - Menggunakan File Batch (Mudah):**
- Double-click file `START_SERVER_NETWORK.bat`
- Biarkan jendela terminal tetap terbuka

**Opsi B - Manual via Terminal:**
```bash
php artisan serve --host=0.0.0.0 --port=8000
```

### 3. Pastikan HP dan Komputer Terhubung ke Wi-Fi yang Sama
- HP dan komputer harus dalam network yang sama (192.168.1.x)

### 4. Akses dari Chrome di HP
Buka Chrome di HP, ketik URL:
```
http://192.168.1.11:8000
```

### 5. Jika Tidak Bisa Akses - Buka Firewall (Windows)

**Cara membuka firewall untuk port 8000:**

1. Buka Windows Defender Firewall:
   - Tekan `Windows + R`
   - Ketik: `wf.msc`
   - Tekan Enter

2. Atau via Control Panel:
   - Buka Control Panel → System and Security → Windows Defender Firewall
   - Klik "Advanced settings"

3. Buat Inbound Rule:
   - Klik "Inbound Rules" di panel kiri
   - Klik "New Rule..." di panel kanan
   - Pilih "Port" → Next
   - Pilih "TCP" → Next
   - Pilih "Specific local ports" → Ketik: `8000` → Next
   - Pilih "Allow the connection" → Next
   - Centang semua (Domain, Private, Public) → Next
   - Nama: "Laravel Development Server" → Finish

4. Buat Outbound Rule (sama seperti di atas):
   - Klik "Outbound Rules" → "New Rule..."
   - Ikuti langkah yang sama

### 6. Alternative: Matikan Firewall Sementara (TIDAK DISARANKAN)
Hanya untuk testing, bisa matikan firewall sementara:
- Control Panel → System and Security → Windows Defender Firewall
- Turn Windows Defender Firewall on or off
- Matikan untuk Private network (sementara)

### 7. Cek IP Address Anda
Jika IP berubah, cek dengan:
```bash
ipconfig
```
Cari "IPv4 Address" di bagian "Wireless LAN adapter Wi-Fi"

### Troubleshooting:

**Tidak bisa akses dari HP:**
1. Pastikan HP dan komputer di Wi-Fi yang sama
2. Pastikan server berjalan dengan `--host=0.0.0.0`
3. Pastikan firewall tidak memblokir port 8000
4. Coba restart server

**Connection timeout:**
- Cek apakah IP address benar
- Cek firewall settings
- Coba ping dari HP: `ping 192.168.1.11`

**Error 403 atau 404:**
- Pastikan URL lengkap: `http://192.168.1.11:8000`
- Coba tambahkan `/` di akhir: `http://192.168.1.11:8000/`

## Catatan Penting:
- Server harus tetap berjalan selama Anda mengakses dari HP
- Jika IP address berubah (misal setelah reconnect Wi-Fi), gunakan IP baru
- Untuk production, gunakan web server seperti Apache/Nginx, bukan `php artisan serve`

