@echo off
title HospitalCare - Menghentikan Aplikasi...
color 0C

echo ============================================
echo      HOSPITAL CARE - STOP SERVER
echo ============================================
echo.

echo [1/2] Menghentikan server PHP di port 8000...
wsl fuser -k 8000/tcp >nul 2>&1

echo [2/2] Membersihkan log sementara...
wsl rm -f /tmp/hospitalcare.log >nul 2>&1

echo.
echo ============================================
echo  Server berhasil dihentikan!
echo  Port 8000 sudah bebas.
echo ============================================
echo.
echo Tekan tombol apapun untuk menutup jendela ini.
pause >nul
