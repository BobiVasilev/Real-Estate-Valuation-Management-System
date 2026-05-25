@echo off
title PHP Web Server Manager
cd /D "%~dp0"

echo ============================================================
echo   PHP Development Web Server / Razvojni spletni streznik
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
echo Starting application web server...
echo Zaganjam spletni streznik aplikacije...
echo.
"%PHP_BIN%" serve.php
if %errorlevel% neq 0 (
    echo.
    echo [ERROR] Server stopped with error code %errorlevel%.
    echo [ERROR] Spletni streznik se je ustavil z napako %errorlevel%.
    echo.
    pause
    exit /b %errorlevel%
)
