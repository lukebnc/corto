#!/bin/bash

echo "========================================"
echo "   C2 Framework - Instalador XAMPP"
echo "========================================"
echo ""

# Colores
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Detectar sistema operativo
if [[ "$OSTYPE" == "linux-gnu"* ]]; then
    XAMPP_PATH="/opt/lampp"
    HTDOCS="$XAMPP_PATH/htdocs"
    MYSQL="$XAMPP_PATH/bin/mysql"
elif [[ "$OSTYPE" == "darwin"* ]]; then
    XAMPP_PATH="/Applications/XAMPP"
    HTDOCS="$XAMPP_PATH/htdocs"
    MYSQL="$XAMPP_PATH/bin/mysql"
else
    echo -e "${RED}[ERROR]${NC} Sistema operativo no soportado"
    exit 1
fi

# Verificar XAMPP
echo "[1/5] Verificando XAMPP..."
if [ ! -d "$XAMPP_PATH" ]; then
    echo -e "${RED}[ERROR]${NC} XAMPP no encontrado en $XAMPP_PATH"
    echo "Por favor instala XAMPP desde: https://www.apachefriends.org/"
    exit 1
fi
echo -e "${GREEN}✓${NC} XAMPP encontrado"
echo ""

# Copiar archivos
echo "[2/5] Copiando archivos PHP..."
if [ -d "$HTDOCS/c2-api" ]; then
    echo "Carpeta c2-api ya existe. Borrando..."
    sudo rm -rf "$HTDOCS/c2-api"
fi
sudo cp -r php-backend "$HTDOCS/c2-api"
sudo chown -R daemon:daemon "$HTDOCS/c2-api"
sudo chmod -R 755 "$HTDOCS/c2-api"
echo -e "${GREEN}✓${NC} Archivos copiados"
echo ""

# Verificar MySQL
echo "[3/5] Verificando MySQL..."
if ! sudo "$MYSQL" -u root -e "SELECT 1;" >/dev/null 2>&1; then
    echo -e "${YELLOW}[ADVERTENCIA]${NC} MySQL no está corriendo"
    echo "Por favor inicia MySQL desde XAMPP Manager"
    read -p "Presiona Enter cuando MySQL esté corriendo..."
fi
echo -e "${GREEN}✓${NC} MySQL verificado"
echo ""

# Importar base de datos
echo "[4/5] Importando base de datos..."
if sudo "$MYSQL" -u root < database.sql 2>/dev/null; then
    echo -e "${GREEN}✓${NC} Base de datos importada"
else
    echo -e "${RED}✗${NC} Error al importar base de datos"
    echo "Por favor importa manualmente database.sql desde phpMyAdmin"
fi
echo ""

# Verificar instalación
echo "[5/5] Verificando instalación..."
if [ -f "$HTDOCS/c2-api/index.php" ]; then
    echo -e "${GREEN}✓${NC} Archivos PHP instalados"
else
    echo -e "${RED}✗${NC} Error en archivos PHP"
fi

if [ -f "$HTDOCS/c2-api/.htaccess" ]; then
    echo -e "${GREEN}✓${NC} .htaccess configurado"
else
    echo -e "${RED}✗${NC} .htaccess no encontrado"
fi

echo ""
echo "========================================"
echo "   Instalación Completada"
echo "========================================"
echo ""
echo "Siguiente paso:"
echo "1. Abre XAMPP Manager"
echo "2. Inicia Apache y MySQL"
echo "3. Visita: http://localhost/c2-api/"
echo ""
echo "Credenciales:"
echo "Usuario: admin"
echo "Password: c2admin123"
echo ""
