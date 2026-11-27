@echo off
title CargoTrace - Klik 2x Langsung Terbuka
cd /d "%~dp0"
set "PHPRC="
echo ========================================================
echo   CargoTrace - Global Logistics ^& Risk Intelligence
echo   Membuka browser ke: http://127.0.0.1:8000 ...
echo   Pastikan MySQL di Laragon sudah menyala (START)!
echo ========================================================
start "" http://127.0.0.1:8000
"C:\laragon\bin\php\php-8.3.36-nts-Win32-vs16-x64\php.exe" -n -d extension_dir=C:/laragon/bin/php/php-8.3.36-nts-Win32-vs16-x64/ext -d extension=mbstring -d extension=openssl -d extension=pdo_mysql -d extension=mysqli -d extension=curl -d extension=fileinfo -S 127.0.0.1:8000 server.php
pause
