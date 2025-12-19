@echo off
echo ========================================
echo    C2 Framework - Instalador XAMPP
echo ========================================
echo.

:: Verificar XAMPP
if not exist "C:\xampp" (
    echo [ERROR] XAMPP no encontrado en C:\xampp
    echo Por favor instala XAMPP desde: https://www.apachefriends.org/
    pause
    exit /b 1
)

echo [1/5] XAMPP encontrado...
echo.

:: Copiar archivos
echo [2/5] Copiando archivos PHP...
if exist "C:\xampp\htdocs\c2-api" (
    echo Carpeta c2-api ya existe. Borrando...
    rmdir /s /q "C:\xampp\htdocs\c2-api"
)
xcopy php-backend C:\xampp\htdocs\c2-api\ /E /I /Q
echo Archivos copiados correctamente.
echo.

:: Verificar MySQL
echo [3/5] Verificando MySQL...
"C:\xampp\mysql\bin\mysql.exe" -u root -e "SELECT 1;" >nul 2>&1
if %errorlevel% neq 0 (
    echo [ADVERTENCIA] MySQL no esta corriendo.
    echo Por favor inicia MySQL desde XAMPP Control Panel.
    pause
)
echo MySQL verificado.
echo.

:: Importar base de datos
echo [4/5] Importando base de datos...
"C:\xampp\mysql\bin\mysql.exe" -u root < database.sql
if %errorlevel% equ 0 (
    echo Base de datos importada correctamente.
) else (
    echo [ERROR] Fallo al importar base de datos.
    echo Por favor importa manualmente database.sql desde phpMyAdmin.
)
echo.

:: Verificar instalacion
echo [5/5] Verificando instalacion...
if exist "C:\xampp\htdocs\c2-api\index.php" (
    echo ✓ Archivos PHP instalados
) else (
    echo ✗ Error en archivos PHP
)

if exist "C:\xampp\htdocs\c2-api\.htaccess" (
    echo ✓ .htaccess configurado
) else (
    echo ✗ .htaccess no encontrado
)

echo.
echo ========================================
echo    Instalacion Completada
echo ========================================
echo.
echo Siguiente paso:
echo 1. Abre XAMPP Control Panel
echo 2. Inicia Apache y MySQL
echo 3. Visita: http://localhost/c2-api/
echo.
echo Credenciales:
echo Usuario: admin
echo Password: c2admin123
echo.
pause
