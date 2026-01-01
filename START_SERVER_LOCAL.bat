@echo off
echo ========================================
echo Starting Laravel Server (Localhost Only)
echo ========================================
echo.
echo Server will be accessible at:
echo http://127.0.0.1:8000
echo http://localhost:8000
echo.
echo Assets sudah ter-build, tidak perlu Vite dev server!
echo.
echo Press Ctrl+C to stop the server
echo ========================================
echo.

php artisan serve

