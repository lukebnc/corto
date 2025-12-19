# 📘 Tutorial Completo - Instalación con XAMPP

## ✅ Paso 1: Verificar XAMPP

1. Asegúrate de tener **XAMPP** instalado
2. Descarga desde: https://www.apachefriends.org/

## 📂 Paso 2: Copiar Archivos

### Windows:
```cmd
xcopy php-backend C:\xampp\htdocs\c2-api\ /E /I
```

### Linux/Mac:
```bash
sudo cp -r php-backend /opt/lampp/htdocs/c2-api
sudo chown -R daemon:daemon /opt/lampp/htdocs/c2-api
```

## 🗄️ Paso 3: Crear Base de Datos

### Opción A: Con phpMyAdmin (Recomendado)

1. Abrir XAMPP Control Panel
2. Iniciar **Apache** y **MySQL**
3. Abrir navegador: `http://localhost/phpmyadmin`
4. Click en pestaña **"Importar"**
5. Click **"Seleccionar archivo"**
6. Buscar y seleccionar: `database.sql`
7. Scroll hasta abajo y click **"Ejecutar"**
8. Verás mensaje: ✅ "Importación finalizada correctamente"

### Opción B: Línea de Comandos

**Windows:**
```cmd
cd C:\xampp\mysql\bin
mysql.exe -u root < C:\ruta\al\archivo\database.sql
```

**Linux:**
```bash
/opt/lampp/bin/mysql -u root < /ruta/al/archivo/database.sql
```

## 🔧 Paso 4: Configurar Conexión

Editar archivo: `C:\xampp\htdocs\c2-api\config\database.php`

Cambiar líneas 8-11 a:

```php
private $host = 'localhost';
private $db_name = 'c2_framework';
private $username = 'root';      // Usuario por defecto XAMPP
private $password = '';          // Sin password por defecto XAMPP
```

## 🚀 Paso 5: Iniciar Servicios

1. Abrir **XAMPP Control Panel**
2. Click en **"Start"** junto a **Apache**
3. Click en **"Start"** junto a **MySQL**

Debe quedar así:
```
Apache   [Running]  [Stop]
MySQL    [Running]  [Stop]
```

## ✅ Paso 6: Verificar Instalación

### Test 1: Acceder al Panel Web

Abrir navegador y visitar: `http://localhost/c2-api/`

Serás redirigido automáticamente a la página de login.

**Debes ver:**
- Página de login con diseño oscuro profesional
- Logo "🛡️ C2 Panel"
- Campos para usuario y contraseña

### Test 2: Login

**Credenciales por defecto:**
- Usuario: `admin`
- Password: `c2admin123`

Click en "Iniciar Sesión"

**Dashboard debe mostrar:**
- 📊 Estadísticas (nodos, comandos, etc.)
- Sidebar con navegación
- Panel principal con cards
- Todo en diseño oscuro moderno

### Test 3: Probar Agente

En una ventana de terminal/CMD:

**Windows:**
```cmd
cd C:\xampp\htdocs\c2-api
php ../../../agent.php
```

**Linux:**
```bash
cd /opt/lampp/htdocs/c2-api
php ../../../agent.php
```

**Debes ver:**
```
===========================================
    C2 Framework - PHP Agent
===========================================
Servidor: http://localhost/c2-api
Hostname: TU-PC
OS: Windows NT
IP: 192.168.1.100
===========================================

[2024-01-15 10:30:00] 🚀 Iniciando agente...
[2024-01-15 10:30:01] ✅ Registrado exitosamente - ID: xxx-xxx-xxx
[2024-01-15 10:30:01] 🔄 Entrando en bucle de polling...
```

Vuelve al navegador y:
1. Click en "💻 Nodos" en el sidebar
2. Deberías ver tu máquina conectada
3. Estado: 🟢 online

### Test 4: Ejecutar Comando

1. Click en "⚡ Comandos" en el sidebar
2. Selecciona tu nodo del dropdown
3. Escribe un comando: `whoami`
4. Click en "⚡ Ejecutar"
5. Espera unos segundos
6. Verás el resultado en el historial de comandos

## 📱 Paso 7: Probar Endpoints

### Registrar un Nodo de Prueba

**cURL:**
```bash
curl -X POST http://localhost/c2-api/nodes/register \
  -H "Content-Type: application/json" \
  -d "{\"hostname\":\"test-pc\",\"os\":\"Windows 10\",\"ip\":\"192.168.1.100\"}"
```

**Respuesta esperada:**
```json
{
  "id": "550e8400-e29b-41d4-a716-446655440000",
  "hostname": "test-pc",
  "os": "Windows 10",
  "ip": "192.168.1.100",
  "token": "abc123...",
  "status": "online",
  "created_at": "2024-01-15T10:30:00+00:00",
  "last_seen": "2024-01-15T10:30:00+00:00"
}
```

### Listar Nodos (con autenticación)

**Primero obtener token:**
```bash
# Guarda el access_token de la respuesta anterior
TOKEN="tu_token_aqui"
```

**Luego listar:**
```bash
curl http://localhost/c2-api/nodes \
  -H "Authorization: Bearer $TOKEN"
```

## 🎨 Paso 8: Crear Frontend Simple (Opcional)

Crear archivo: `C:\xampp\htdocs\panel.html`

```html
<!DOCTYPE html>
<html>
<head>
    <title>C2 Panel</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #1a1a1a; color: #fff; }
        .container { max-width: 1200px; margin: 0 auto; }
        input, button { padding: 10px; margin: 5px; }
        button { background: #4CAF50; color: white; border: none; cursor: pointer; }
        #response { background: #2d2d2d; padding: 15px; margin-top: 20px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🛡️ C2 Framework Panel</h1>
        
        <h2>Login</h2>
        <input type="text" id="username" placeholder="Username" value="admin">
        <input type="password" id="password" placeholder="Password" value="c2admin123">
        <button onclick="login()">Login</button>
        
        <h2>Nodes</h2>
        <button onclick="getNodes()">Ver Nodos</button>
        
        <h2>Response</h2>
        <pre id="response"></pre>
    </div>
    
    <script>
        let token = '';
        const API = 'http://localhost/c2-api';
        
        async function login() {
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            
            const response = await fetch(`${API}/auth/login`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ username, password })
            });
            
            const data = await response.json();
            if (data.access_token) {
                token = data.access_token;
                document.getElementById('response').textContent = '✅ Login exitoso!\n' + JSON.stringify(data, null, 2);
            } else {
                document.getElementById('response').textContent = '❌ Login fallido\n' + JSON.stringify(data, null, 2);
            }
        }
        
        async function getNodes() {
            if (!token) {
                alert('Primero debes hacer login');
                return;
            }
            
            const response = await fetch(`${API}/nodes`, {
                headers: { 'Authorization': `Bearer ${token}` }
            });
            
            const data = await response.json();
            document.getElementById('response').textContent = JSON.stringify(data, null, 2);
        }
    </script>
</body>
</html>
```

Acceder a: `http://localhost/panel.html`

## 🔧 Configuración Avanzada

### Habilitar mod_rewrite en XAMPP

1. Abrir: `C:\xampp\apache\conf\httpd.conf`
2. Buscar línea: `#LoadModule rewrite_module modules/mod_rewrite.so`
3. Quitar el `#` al inicio
4. Guardar y reiniciar Apache

### Cambiar Puerto de Apache

Si el puerto 80 está ocupado:

1. Abrir: `C:\xampp\apache\conf\httpd.conf`
2. Buscar: `Listen 80`
3. Cambiar a: `Listen 8080`
4. Reiniciar Apache
5. Acceder con: `http://localhost:8080/c2-api/`

## 🐛 Solución de Problemas

### Error: "Connection failed"

**Solución:**
1. Verificar que MySQL esté corriendo
2. Abrir phpMyAdmin y verificar que la base de datos existe
3. Revisar credenciales en `config/database.php`

### Error: "404 Not Found"

**Solución:**
1. Verificar que los archivos están en: `C:\xampp\htdocs\c2-api\`
2. Verificar que existe el archivo `.htaccess`
3. Habilitar mod_rewrite (ver sección anterior)

### Error: "Call to undefined function openssl_random_pseudo_bytes"

**Solución:**
1. Abrir: `C:\xampp\php\php.ini`
2. Buscar: `;extension=openssl`
3. Quitar el `;` al inicio: `extension=openssl`
4. Reiniciar Apache

### Error: "PDO extension not found"

**Solución:**
1. Abrir: `C:\xampp\php\php.ini`
2. Descomentar:
   ```
   extension=pdo_mysql
   extension=mysqli
   ```
3. Reiniciar Apache

### Apache no inicia

**Causas comunes:**
- Puerto 80 ocupado por Skype/IIS
- Firewall bloqueando

**Solución:**
1. Cerrar Skype o cambiar su puerto
2. Detener IIS: `net stop was /y`
3. Cambiar puerto de Apache a 8080 (ver arriba)

## 📊 Verificación Final

✅ **Checklist:**
- [ ] XAMPP instalado
- [ ] Apache corriendo (verde)
- [ ] MySQL corriendo (verde)
- [ ] Base de datos `c2_framework` creada
- [ ] Archivos copiados a `htdocs/c2-api/`
- [ ] API responde en `http://localhost/c2-api/`
- [ ] Login funciona y devuelve token
- [ ] Tabla `users` tiene usuario admin

## 🎉 ¡Instalación Completa!

Tu sistema está listo para usar:

**API URL:** `http://localhost/c2-api/`

**Credenciales:**
- Usuario: `admin`
- Password: `c2admin123`

**Panel Web:** `http://localhost/panel.html` (si lo creaste)

## 📞 Soporte

**Ver logs de Apache:**
```
C:\xampp\apache\logs\error.log
```

**Ver logs de PHP:**
```
C:\xampp\php\logs\php_error_log
```

**Reiniciar servicios:**
- Desde XAMPP Control Panel: Click en "Stop" y luego "Start"
