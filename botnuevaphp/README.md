# C2 Framework - PHP + MySQL

Sistema profesional en PHP puro para usar con XAMPP.

## 📋 Requisitos

- XAMPP (PHP 7.4+ y MySQL 8.0+)
- Extensiones PHP: pdo_mysql, openssl, json, mbstring

## 🚀 Instalación XAMPP

### 1. Copiar Archivos

```bash
# Copiar el backend PHP a htdocs
cp -r php-backend C:\xampp\htdocs\c2-api
```

### 2. Importar Base de Datos

1. Abrir **phpMyAdmin**: `http://localhost/phpmyadmin`
2. Click en "Importar"
3. Seleccionar archivo `database.sql`
4. Click "Ejecutar"

### 3. Configurar Conexión

Editar `C:\xampp\htdocs\c2-api\config\database.php`:

```php
private $host = 'localhost';
private $db_name = 'c2_framework';
private $username = 'root';  // Usuario XAMPP por defecto
private $password = '';      // Sin password en XAMPP por defecto
```

### 4. Iniciar Servicios

1. Abrir **XAMPP Control Panel**
2. Iniciar **Apache**
3. Iniciar **MySQL**

## ✅ Verificar Instalación

### Acceder al Panel Web

Abrir navegador: `http://localhost/c2-api/`

Serás redirigido al panel de login.

**Credenciales por defecto:**
- 👤 Usuario: `admin`
- 🔑 Password: `c2admin123`

### Dashboard Web Completo

Una vez dentro tendrás acceso a:
- 📊 Dashboard con estadísticas en tiempo real
- 💻 Gestión de nodos conectados
- ⚡ Ejecución de comandos remotos
- 🔥 Funciones avanzadas (screenshots, keylogger, etc.)
- 📝 Logs de auditoría

## 🤖 Ejecutar el Agente

### En la misma máquina (prueba local):

```bash
php /app/agent.php
```

### En otra máquina:

1. Descargar agente desde el panel web (botón "📥 Descargar Agente")
2. O copiar el archivo `/app/agent.php`
3. Editar el agente y cambiar la línea 9:
   ```php
   define('C2_SERVER', 'http://TU_IP_SERVIDOR/c2-api');
   ```
4. Ejecutar:
   ```bash
   php agent.php
   ```

El agente aparecerá automáticamente en el panel web.

## 📁 Estructura

```
php-backend/
├── config/
│   ├── config.php       # Configuración general
│   └── database.php     # Configuración BD
├── middleware/
│   └── Auth.php         # Autenticación JWT
├── models/
│   ├── Node.php         # Modelo de nodos
│   ├── Command.php      # Modelo de comandos
│   └── AuditLog.php     # Modelo de logs
├── utils/
│   ├── JWT.php          # Manejo de tokens
│   └── Encryption.php   # Cifrado AES
├── panel/               # Dashboard Web (NUEVO)
│   ├── index.php        # Panel principal
│   ├── login.php        # Página de login
│   ├── logout.php       # Cerrar sesión
│   └── assets/
│       ├── style.css    # Estilos del panel
│       └── app.js       # Lógica JavaScript
├── index.php            # Router API principal
├── download-agent.php   # Descargar agente
└── .htaccess           # Configuración Apache

agent.php                # Agente PHP para máquinas objetivo (NUEVO)
database.sql             # Base de datos MySQL
```

## 🔧 Endpoints API

### Web Panel
- `GET /panel/` - Dashboard web completo
- `POST /panel/login.php` - Login al panel

### Autenticación
- `POST /auth/login` - Login API

### Nodos
- `GET /nodes` - Listar nodos
- `GET /nodes/{id}` - Ver nodo específico
- `POST /nodes/register` - Registrar nodo
- `DELETE /nodes/{id}` - Eliminar nodo

### Comandos
- `POST /commands` - Crear comando
- `GET /commands` - Listar comandos
- `POST /commands/result` - Actualizar resultado

### Estadísticas
- `GET /stats` - Dashboard stats
- `GET /logs` - Logs de auditoría

## 🐛 Troubleshooting

### Error: "Connection failed"
```bash
# Verificar que MySQL esté corriendo en XAMPP
# Verificar credenciales en config/database.php
```

### Error: "404 Not Found"
```bash
# Asegurarse que mod_rewrite está activo en Apache
# Verificar que existe .htaccess en la carpeta
```

### Error: "PDO extension not found"
```bash
# En php.ini descomentar:
extension=pdo_mysql
# Reiniciar Apache desde XAMPP
```

## ⚠️ Nota Legal

Este software es para **FINES EDUCATIVOS ÚNICAMENTE**.
El uso no autorizado es ILEGAL.

## 📞 Soporte

Para problemas:
1. Ver logs de Apache en XAMPP
2. Verificar conexión a MySQL en phpMyAdmin
3. Probar API: `http://localhost/c2-api/`
