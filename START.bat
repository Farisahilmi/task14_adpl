@echo off
title HospitalCare - Menjalankan Aplikasi...
color 0A

echo ============================================
echo      HOSPITAL CARE - STARTER
echo ============================================
echo.

REM Kill any process on port 8000
echo [1/3] Membersihkan port 8000...
wsl fuser -k 8000/tcp >nul 2>&1
timeout /t 1 /nobreak >nul

REM Start PHP server via WSL in background
echo [2/3] Menjalankan server PHP di localhost:8000...
start /B wsl bash -c "cd /mnt/d/Projects/HospitalCareProject && php -S localhost:8000 >> /tmp/hospitalcare.log 2>&1"

REM Wait a moment for server to boot
timeout /t 2 /nobreak >nul

REM Open browser
echo [3/3] Membuka browser...
start http://localhost:8000/index.html

echo.
echo ============================================
echo  Aplikasi sudah berjalan!
echo  URL: http://localhost:8000/index.html
echo.
echo  Akun Tersedia:
echo  [Admin]   admin@hospital.com / admin123
echo  [Dokter]  dokter@hospital.com / dokter123
echo  [Pasien]  pasien@hospital.com / pasien123
echo ============================================
echo.
echo Server berjalan di background.
echo Tutup jendela ini jika sudah selesai, atau
echo tekan tombol apapun untuk menutup jendela ini.
echo.
pause >nul
