@echo off
echo ========================================
echo Fix Design Setelah Mati Lampu
echo ========================================
echo.
echo Langkah 1: Rebuilding assets...
call npm run build
echo.
echo Langkah 2: Clearing cache...
php artisan optimize:clear
php artisan view:clear
php artisan config:clear
echo.
echo ========================================
echo Selesai!
echo ========================================
echo.
echo Sekarang jalankan server dengan:
echo php artisan serve
echo.
echo Lalu di browser, tekan Ctrl+F5 untuk hard refresh
echo.
pause









