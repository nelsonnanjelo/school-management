
@echo off
cd /d "%~dp0"

echo Exporting project source code...

(
echo ================= BLADE VIEWS =================
for /r "resources\views" %%f in (*.blade.php) do (
    echo.
    echo ========== %%f ==========
    type "%%f"
)

echo ================= CONTROLLERS =================
for /r "app\Http\Controllers" %%f in (*.php) do (
    echo.
    echo ========== %%f ==========
    type "%%f"
)

echo ================= MODELS =================
for /r "app\Models" %%f in (*.php) do (
    echo.
    echo ========== %%f ==========
    type "%%f"
)

echo ================= SEEDERS =================
for /r "database\seeders" %%f in (*.php) do (
    echo.
    echo ========== %%f ==========
    type "%%f"
)

echo ================= PERMISSION CONFIG =================
type "config\permission.php"

) > project_source.txt

php artisan route:list > project_routes.txt

echo.
echo Export completed!
echo Files created:
echo project_source.txt
echo project_routes.txt
pause

