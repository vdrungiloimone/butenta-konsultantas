@echo off
cd /d C:\xampp\htdocs\butenta-konsultantas
set PATH=C:\xampp\php;%PATH%
php artisan migrate --force
php artisan butenta:import
pause
