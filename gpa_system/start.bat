@echo off
title GPA System - Dev Server
color 0A
echo ================================================
echo   Academic GPA Management System - Dev Server
echo ================================================
echo.

:: ── Try PHP in PATH first ────────────────────────────────────────────────────
set PHP_EXE=
where php >nul 2>&1
if %errorlevel% equ 0 (
    set PHP_EXE=php
    goto :found
)

:: ── Search common Windows PHP installation paths ────────────────────────────
for %%P in (
    "C:\php\php.exe"
    "C:\php8\php.exe"
    "C:\php81\php.exe"
    "C:\php82\php.exe"
    "C:\php83\php.exe"
    "C:\xampp\php\php.exe"
    "C:\xampp8\php\php.exe"
    "C:\wamp\bin\php\php8.0.0\php.exe"
    "C:\wamp64\bin\php\php8.0.0\php.exe"
    "C:\wamp64\bin\php\php8.1.0\php.exe"
    "C:\wamp64\bin\php\php8.2.0\php.exe"
    "C:\wamp64\bin\php\php8.3.0\php.exe"
    "C:\laragon\bin\php\php-8.0\php.exe"
    "C:\laragon\bin\php\php-8.1\php.exe"
    "C:\laragon\bin\php\php-8.2\php.exe"
    "C:\laragon\bin\php\php-8.3\php.exe"
    "C:\laragon\bin\php\php-8.4\php.exe"
    "C:\mamp\bin\php\php8.0.1\php.exe"
    "C:\MAMP\bin\php\php8.1.0\php.exe"
    "C:\MAMP\bin\php\php8.2.0\php.exe"
    "C:\herd\bin\php\php.exe"
    "C:\tools\php\php.exe"
    "%LOCALAPPDATA%\Programs\php\php.exe"
    "%PROGRAMFILES%\php\php.exe"
    "%PROGRAMFILES(x86)%\php\php.exe"
) do (
    if exist %%P (
        set PHP_EXE=%%P
        goto :found
    )
)

:: ── Try finding PHP by searching wamp64 sub-folders ─────────────────────────
for /d %%D in ("C:\wamp64\bin\php\php*") do (
    if exist "%%D\php.exe" (
        set PHP_EXE=%%D\php.exe
        goto :found
    )
)
for /d %%D in ("C:\laragon\bin\php\php*") do (
    if exist "%%D\php.exe" (
        set PHP_EXE=%%D\php.exe
        goto :found
    )
)

:: ── Not found ────────────────────────────────────────────────────────────────
echo [ERROR] PHP not found automatically.
echo.
echo Please tell me which web server you use and I will fix this.
echo.
echo Options:
echo   1. Edit this file and set PHP_EXE manually, for example:
echo      set PHP_EXE=C:\yourserver\bin\php\php.exe
echo.
echo   2. Or add your PHP folder to Windows PATH:
echo      Settings ^> System ^> Advanced ^> Environment Variables
echo.
pause
exit /b 1

:found
echo [OK] Found PHP at: %PHP_EXE%
echo.
"%PHP_EXE%" --version
echo.
echo ================================================
echo   Server starting at: http://localhost:8000
echo.
echo   FIRST TIME: Visit http://localhost:8000/setup.php
echo   Then go to: http://localhost:8000
echo.
echo   Press Ctrl+C to stop.
echo ================================================
echo.

"%PHP_EXE%" -S localhost:8000 -t "%~dp0"
pause
