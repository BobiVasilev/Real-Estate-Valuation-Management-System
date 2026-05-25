@echo off
title SQL Database Server Manager
cd /D "%~dp0"

echo ============================================================
echo   SQL Database Server Manager / Upravitelj zbirke podatkov
echo ============================================================
echo.

set PHP_BIN=C:\xampp\php\php.exe

:: Check if XAMPP PHP exists
if exist "%PHP_BIN%" (
    goto run
)

:: Check if PHP is on PATH
where php >nul 2>nul
if %errorlevel% equ 0 (
    set PHP_BIN=php
    goto run
)

:: If not found, show error and exit
echo [ERROR] PHP was not found!
echo [ERROR] PHP ni bil najden!
echo.
echo Please install XAMPP to C:\xampp or add PHP to your system PATH.
echo Prosimo, namestite XAMPP v C:\xampp ali dodajte PHP v sistemsko pot (PATH).
echo.
pause
exit /b 1

:run
"%PHP_BIN%" start_db.php
if %errorlevel% neq 0 (
    echo.
    echo [ERROR] Script finished with errors.
    echo [ERROR] Skript se je koncal z napakami.
    echo.
    pause
    exit /b %errorlevel%
)

echo.
echo ============================================================
echo   Database is ready to use! / Zbirka podatkov je pripravljena!
echo ============================================================
echo.
pause
