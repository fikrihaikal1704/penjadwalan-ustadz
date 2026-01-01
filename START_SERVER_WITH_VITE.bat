@echo off
echo ========================================
echo Starting Laravel Server + Vite for Network Access
echo ========================================
echo.
echo Your IP Address: 192.168.1.6
echo.
echo Server will be accessible from your phone at:
echo http://192.168.1.6:8000
echo.
echo Make sure your phone is connected to the same Wi-Fi network!
echo.
echo Press Ctrl+C to stop the servers
echo ========================================
echo.

start "Laravel Server" cmd /k "php artisan serve --host=0.0.0.0 --port=8000"
timeout /t 3
start "Vite Dev Server" cmd /k "npm run dev -- --host 0.0.0.0"

echo.
echo Servers are starting...
echo Laravel Server: http://192.168.1.6:8000
echo Vite Dev Server will be accessible from network
echo.
echo Press any key to close this window (servers will continue running)
pause

