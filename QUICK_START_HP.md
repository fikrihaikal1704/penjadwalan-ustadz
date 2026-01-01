# 🚀 Quick Start: Akses dari HP

## IP Address Anda
**Wi-Fi IP:** `192.168.1.6`

---

## ⚡ Langkah Cepat (3 Langkah)

### 1️⃣ Build Assets (Jika Belum)
```bash
npm run build
```

### 2️⃣ Jalankan Server
**Double-click:** `START_SERVER_NETWORK.bat`

Atau manual:
```bash
php artisan serve --host=0.0.0.0 --port=8000
```

### 3️⃣ Akses dari HP
Buka browser di HP, ketik:
```
http://192.168.1.6:8000
```

---

## ⚠️ Jika Tidak Bisa Akses

### Buka Firewall (PENTING!)
**Double-click:** `BUKA_FIREWALL.bat` (Run as Administrator)

Atau manual via PowerShell (Run as Administrator):
```powershell
netsh advfirewall firewall add rule name="Laravel Dev Server Inbound" dir=in action=allow protocol=TCP localport=8000
netsh advfirewall firewall add rule name="Laravel Dev Server Outbound" dir=out action=allow protocol=TCP localport=8000
```

---

## ✅ Checklist

- [ ] HP dan komputer terhubung ke Wi-Fi yang sama
- [ ] Firewall sudah dibuka (port 8000)
- [ ] Server berjalan dengan `--host=0.0.0.0`
- [ ] Assets sudah ter-build (`npm run build`)

---

## 📱 URL untuk HP
```
http://192.168.1.6:8000
```

---

**Selamat! Aplikasi Anda sekarang bisa diakses dari HP! 📱**








