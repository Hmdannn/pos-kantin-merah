@echo off
setlocal enabledelayedexpansion

REM Pastikan System32 selalu ada di PATH walaupun PATH sistem bermasalah
if not defined SystemRoot set "SystemRoot=C:\Windows"
set "PATH=%SystemRoot%\System32;%SystemRoot%;%SystemRoot%\System32\WindowsPowerShell\v1.0;%PATH%"

set "ROBO=%SystemRoot%\System32\robocopy.exe"
set "XCPY=%SystemRoot%\System32\xcopy.exe"

REM ====================================================================
REM Generator Folder "htdocs" Siap Upload FTP InfinityFree
REM Lokasi target: sejajar dengan folder pos-kantin-merah (..\htdocs)
REM ====================================================================

set "SRC=%~dp0"
if "%SRC:~-1%"=="\" set "SRC=%SRC:~0,-1%"
for %%I in ("%SRC%\..") do set "PARENT=%%~fI"
set "TARGET=%PARENT%\htdocs"

echo ====================================================================
echo Membuat folder siap FTP InfinityFree di:
echo   %TARGET%
echo ====================================================================
echo.

if not exist "%SRC%\public\index.php" (
    echo [ERROR] Folder public\ tidak ditemukan di %SRC%
    pause
    exit /b 1
)

if not exist "%SRC%\vendor\autoload.php" (
    echo [ERROR] Folder vendor\ tidak ditemukan. Jalankan "composer install" terlebih dahulu.
    pause
    exit /b 1
)

if exist "%TARGET%" (
    echo Membersihkan folder target lama...
    rmdir /s /q "%TARGET%"
)

mkdir "%TARGET%"
mkdir "%TARGET%\pos-app"

echo [1/5] Menyalin isi public\ ke root htdocs\ ...
call :copy_dir "%SRC%\public" "%TARGET%"
if errorlevel 1 goto :copy_error

echo [2/5] Menyalin folder app\ ke htdocs\pos-app\app\ ...
call :copy_dir "%SRC%\app" "%TARGET%\pos-app\app"
if errorlevel 1 goto :copy_error

echo [3/5] Menyalin folder vendor\ ke htdocs\pos-app\vendor\ ...
call :copy_dir "%SRC%\vendor" "%TARGET%\pos-app\vendor"
if errorlevel 1 goto :copy_error

echo [4/5] Menyiapkan folder writable\ bersih ...
mkdir "%TARGET%\pos-app\writable"
mkdir "%TARGET%\pos-app\writable\cache"
mkdir "%TARGET%\pos-app\writable\logs"
mkdir "%TARGET%\pos-app\writable\session"
mkdir "%TARGET%\pos-app\writable\uploads"
if exist "%SRC%\writable\.htaccess" copy /Y "%SRC%\writable\.htaccess" "%TARGET%\pos-app\writable\.htaccess" >nul
if exist "%SRC%\writable\index.html" copy /Y "%SRC%\writable\index.html" "%TARGET%\pos-app\writable\index.html" >nul
for %%D in (cache logs session uploads) do (
    if exist "%SRC%\writable\%%D\index.html" copy /Y "%SRC%\writable\%%D\index.html" "%TARGET%\pos-app\writable\%%D\index.html" >nul
)

echo [5/5] Membuat proteksi .htaccess & template .env di htdocs\pos-app\ ...
(
    echo ^<IfModule authz_core_module^>
    echo     Require all denied
    echo ^</IfModule^>
    echo ^<IfModule !authz_core_module^>
    echo     Deny from all
    echo ^</IfModule^>
) > "%TARGET%\pos-app\.htaccess"

(
    echo CI_ENVIRONMENT = production
    echo.
    echo app.baseURL = 'http://aldooktavian.infinityfree.io/'
    echo app.indexPage = ''
    echo.
    echo database.default.hostname = sql101.infinityfree.com
    echo database.default.database = if0_43497466_kantin_merah_db
    echo database.default.username = if0_43497466
    echo database.default.password = GANTI_DENGAN_PASSWORD_HOSTING_ANDA
    echo database.default.DBDriver = MySQLi
    echo database.default.DBPrefix =
    echo database.default.port = 3306
) > "%TARGET%\pos-app\.env"

echo.
echo ====================================================================
echo SELESAI! Folder htdocs siap upload berhasil dibuat di:
echo   %TARGET%
echo.
echo LANGKAH SELANJUTNYA:
echo   1. Buka %TARGET%\pos-app\.env dan isi database.default.password
echo   2. Di FileZilla / WinSCP, buka folder /htdocs di server InfinityFree
echo   3. Upload SEMUA ISI di dalam %TARGET% ke /htdocs di server
echo ====================================================================
echo.
pause
exit /b 0

:copy_dir
set "FROM=%~1"
set "TO=%~2"
if not exist "%TO%" mkdir "%TO%"
if exist "%ROBO%" (
    "%ROBO%" "%FROM%" "%TO%" /E /NFL /NDL /NJH /NJS /NC /NS
    if errorlevel 8 exit /b 1
    exit /b 0
)
if exist "%XCPY%" (
    "%XCPY%" "%FROM%\*" "%TO%\" /E /I /H /Y /Q
    if errorlevel 1 exit /b 1
    exit /b 0
)
echo [ERROR] robocopy.exe maupun xcopy.exe tidak ditemukan di %SystemRoot%\System32.
exit /b 1

:copy_error
echo [ERROR] Terjadi kegagalan saat menyalin file.
pause
exit /b 1
