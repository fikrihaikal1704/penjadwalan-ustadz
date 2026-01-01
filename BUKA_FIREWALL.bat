@echo off
echo ========================================
echo Membuka Firewall untuk Laravel Server
echo ========================================
echo.
echo Script ini akan membuka port 8000 di Windows Firewall
echo.
echo PERHATIAN: Script ini memerlukan Administrator privileges!
echo.
pause

echo.
echo Membuka firewall untuk port 8000...
echo.

netsh advfirewall firewall add rule name="Laravel Dev Server Inbound" dir=in action=allow protocol=TCP localport=8000
netsh advfirewall firewall add rule name="Laravel Dev Server Outbound" dir=out action=allow protocol=TCP localport=8000

echo.
echo ========================================
echo Selesai!
echo ========================================
echo.
echo Firewall sudah dibuka untuk port 8000
echo.
echo Jika masih tidak bisa akses dari HP:
echo 1. Pastikan HP dan komputer di Wi-Fi yang sama
echo 2. Cek IP address dengan: ipconfig
echo 3. Coba akses: http://192.168.1.6:8000
echo.
pause








