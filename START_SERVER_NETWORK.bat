@echo off
echo ========================================
echo Starting Laravel Server for Network Access
echo ========================================
echo.
echo Your IP Address: 192.168.1.6
echo.
echo Server will be accessible from your phone at:
echo http://192.168.1.6:8000
echo.
echo Make sure your phone is connected to the same Wi-Fi network!
echo.
echo Press Ctrl+C to stop the server
echo ========================================
echo.

php artisan serve --host=0.0.0.0 --port=8000

pause

