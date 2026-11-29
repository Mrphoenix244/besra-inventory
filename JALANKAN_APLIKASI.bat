@echo off
setlocal EnableExtensions
cd /d "%~dp0"
title Besra Inventory
color 1F

if not exist ".env" (
    echo Aplikasi belum disiapkan.
    echo Jalankan SETUP_OTOMATIS.bat terlebih dahulu.
    pause
    exit /b 1
)

if not exist "vendor\autoload.php" (
    echo Komponen Laravel belum tersedia.
    echo Jalankan SETUP_OTOMATIS.bat terlebih dahulu.
    pause
    exit /b 1
)

echo ============================================================
echo BESRA INVENTORY SEDANG DIJALANKAN
echo ============================================================
echo.
echo Alamat: http://127.0.0.1:8000
echo Tutup jendela ini untuk menghentikan aplikasi.
echo.
start "" /b cmd /c "ping 127.0.0.1 -n 3 >nul & start http://127.0.0.1:8000"
php artisan serve
