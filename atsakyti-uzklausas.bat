@echo off
cd /d C:\xampp\htdocs\butenta-konsultantas
set PATH=C:\xampp\php;%PATH%
echo Bandomasis paleidimas (nieko nerasoma i DB):
php artisan requests:answer --dry --limit=3
pause
