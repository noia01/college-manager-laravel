@echo off
setlocal
for %%I in (php.exe) do set "PHP_EXE=%%~$PATH:I"
if not defined PHP_EXE (
    echo PHP was not found in PATH.
    exit /b 1
)
for %%I in ("%PHP_EXE%") do set "PHP_EXT=%%~dpIext"
if not exist "%PHP_EXT%\php_pdo_sqlite.dll" (
    echo The PHP installation does not include pdo_sqlite.
    exit /b 1
)
set "PHP_INI_DIR=%~dp0.php-local"
if not exist "%PHP_INI_DIR%" mkdir "%PHP_INI_DIR%"
> "%PHP_INI_DIR%\php.ini" echo extension_dir="%PHP_EXT%"
for %%E in (curl fileinfo mbstring openssl pdo_sqlite sqlite3 zip) do >> "%PHP_INI_DIR%\php.ini" echo extension=%%E
set "PHPRC=%PHP_INI_DIR%"
cd /d "%~dp0"
"%PHP_EXE%" artisan serve --no-reload %*
