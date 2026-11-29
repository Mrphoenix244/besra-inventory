@echo off
setlocal EnableExtensions
cd /d "%~dp0"
title Setup Otomatis Besra Inventory
color 1F

echo ============================================================
echo       SETUP OTOMATIS BESRA INVENTORY - LARAVEL + MYSQL
echo ============================================================
echo.

> ".besra_write_test" echo test
if not exist ".besra_write_test" (
    echo [GAGAL] Folder ini tidak dapat ditulis oleh Windows.
    echo Ekstrak aplikasi ke C:\BesraInventory lalu coba kembali.
    pause
    exit /b 1
)
del /f /q ".besra_write_test" >nul 2>&1

where php >nul 2>&1
if errorlevel 1 (
    echo [GAGAL] PHP tidak ditemukan pada PATH Windows.
    echo Buka AMPPS, aktifkan PHP, lalu jalankan kembali file ini.
    pause
    exit /b 1
)

where composer >nul 2>&1
if errorlevel 1 (
    echo [GAGAL] Composer tidak ditemukan pada PATH Windows.
    echo Instal/aktifkan Composer, lalu jalankan kembali file ini.
    pause
    exit /b 1
)

set "MYSQL_EXE="
if exist "C:\Program Files\Ampps\mysql\bin\mysql.exe" set "MYSQL_EXE=C:\Program Files\Ampps\mysql\bin\mysql.exe"
if exist "C:\Program Files (x86)\Ampps\mysql\bin\mysql.exe" set "MYSQL_EXE=C:\Program Files (x86)\Ampps\mysql\bin\mysql.exe"
if not defined MYSQL_EXE (
    where mysql >nul 2>&1
    if not errorlevel 1 set "MYSQL_EXE=mysql"
)
if not defined MYSQL_EXE (
    echo [GAGAL] MySQL AMPPS tidak ditemukan.
    echo Pastikan AMPPS terpasang dan layanan MySQL sudah berjalan.
    pause
    exit /b 1
)

echo [1/6] Menyiapkan komponen Laravel...
call composer install --prefer-dist --no-interaction
if errorlevel 1 (
    echo.
    echo [GAGAL] Composer tidak berhasil.
    echo Pastikan ekstensi ZIP PHP aktif dan folder bukan Desktop/OneDrive.
    pause
    exit /b 1
)

echo.
echo [2/6] Membuat database dan akun aplikasi.
echo Masukkan password ROOT MySQL AMPPS saat diminta.
echo Password tidak akan terlihat saat diketik. Ini normal.
"%MYSQL_EXE%" -u root -p < "database\setup_mysql.sql"
if errorlevel 1 (
    echo.
    echo [GAGAL] Password root MySQL salah atau layanan MySQL belum aktif.
    echo Jalankan file ini kembali dan masukkan password yang digunakan
    echo saat berhasil masuk ke MySQL Monitor.
    pause
    exit /b 1
)

echo [3/6] Membuat konfigurasi aplikasi...
copy /y ".env.ready" ".env" >nul
if exist "bootstrap\cache\config.php" del /f /q "bootstrap\cache\config.php" >nul 2>&1

echo [4/6] Membuat kunci keamanan...
php artisan key:generate --force
if errorlevel 1 goto setup_failed
php artisan config:clear
if errorlevel 1 goto setup_failed

echo [5/6] Membuat tabel dan data contoh...
php artisan migrate --seed --force
if errorlevel 1 goto setup_failed

echo [6/6] Setup selesai.
echo.
echo ============================================================
echo APLIKASI BERHASIL DISIAPKAN
echo ============================================================
echo URL      : http://127.0.0.1:8000
echo Email    : admin@besra.test
echo Password : Password123!
echo.
echo Jangan tutup jendela server yang akan terbuka.
echo Tekan sembarang tombol untuk menjalankan aplikasi...
pause >nul
start "" /b cmd /c "ping 127.0.0.1 -n 3 >nul & start http://127.0.0.1:8000"
php artisan serve
exit /b 0

:setup_failed
echo.
echo [GAGAL] Laravel tidak berhasil menyelesaikan setup.
echo Periksa pesan tepat di atas baris ini.
pause
exit /b 1
