<?php
session_start();

// Verificar login
if (!isset($_SESSION['token'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>C2 Framework - Dashboard</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="logo">
                <h2>🛡️ C2 Panel</h2>
            </div>
            <nav class="nav">
                <a href="#" class="nav-item active" data-page="dashboard">
                    <span>📊</span> Dashboard
                </a>
                <a href="#" class="nav-item" data-page="nodes">
                    <span>💻</span> Nodos
                </a>
                <a href="#" class="nav-item" data-page="commands">
                    <span>⚡</span> Comandos
                </a>
                <a href="#" class="nav-item" data-page="advanced">
                    <span>🔥</span> Avanzado
                </a>
                <a href="#" class="nav-item" data-page="logs">
                    <span>📝</span> Logs
                </a>
                <a href="logout.php" class="nav-item logout">
                    <span>🚪</span> Salir
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="header">
                <h1 id="page-title">Dashboard</h1>
                <div class="user-info">
                    <span>👤 <?php echo $_SESSION['username']; ?></span>
                </div>
            </header>

            <!-- Dashboard Page -->
            <div id="dashboard-page" class="page active">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">💻</div>
                        <div class="stat-info">
                            <h3 id="total-nodes">0</h3>
                            <p>Nodos Totales</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">🟢</div>
                        <div class="stat-info">
                            <h3 id="online-nodes">0</h3>
                            <p>En Línea</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">⚡</div>
                        <div class="stat-info">
                            <h3 id="total-commands">0</h3>
                            <p>Comandos Ejecutados</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">📊</div>
                        <div class="stat-info">
                            <h3 id="success-rate">0%</h3>
                            <p>Tasa de Éxito</p>
                        </div>
                    </div>
                </div>

                <div class="chart-container">
                    <h2>Nodos Activos Recientes</h2>
                    <div id="nodes-list-preview"></div>
                </div>
            </div>

            <!-- Nodes Page -->
            <div id="nodes-page" class="page">
                <div class="page-actions">
                    <button class="btn btn-primary" onclick="refreshNodes()">🔄 Actualizar</button>
                    <button class="btn btn-success" onclick="showAgentInfo()">📥 Descargar Agente</button>
                </div>
                <div id="nodes-container"></div>
            </div>

            <!-- Commands Page -->
            <div id="commands-page" class="page">
                <div class="command-panel">
                    <h3>Ejecutar Comando</h3>
                    <select id="target-node" class="input">
                        <option value="">Seleccionar nodo...</option>
                    </select>
                    <textarea id="command-input" class="input" placeholder="Escribe el comando..." rows="3"></textarea>
                    <button class="btn btn-primary" onclick="executeCommand()">⚡ Ejecutar</button>
                </div>
                <div class="command-history">
                    <h3>Historial de Comandos</h3>
                    <div id="commands-list"></div>
                </div>
            </div>

            <!-- Advanced Page -->
            <div id="advanced-page" class="page">
                <div class="advanced-grid">
                    <div class="feature-card">
                        <h3>📸 Screenshot</h3>
                        <p>Capturar pantalla del nodo</p>
                        <select id="screenshot-node" class="input">
                            <option value="">Seleccionar nodo...</option>
                        </select>
                        <button class="btn btn-primary" onclick="captureScreenshot()">Capturar</button>
                        <div id="screenshot-result"></div>
                    </div>

                    <div class="feature-card">
                        <h3>⌨️ Keylogger</h3>
                        <p>Capturar pulsaciones de teclado</p>
                        <select id="keylogger-node" class="input">
                            <option value="">Seleccionar nodo...</option>
                        </select>
                        <button class="btn btn-success" onclick="startKeylogger()">Iniciar</button>
                        <button class="btn btn-danger" onclick="stopKeylogger()">Detener</button>
                    </div>

                    <div class="feature-card">
                        <h3>🍪 Cookie Stealer</h3>
                        <p>Extraer cookies del navegador</p>
                        <select id="cookie-node" class="input">
                            <option value="">Seleccionar nodo...</option>
                        </select>
                        <button class="btn btn-primary" onclick="stealCookies()">Extraer</button>
                    </div>

                    <div class="feature-card">
                        <h3>📁 File Browser</h3>
                        <p>Navegar archivos remotos</p>
                        <select id="file-node" class="input">
                            <option value="">Seleccionar nodo...</option>
                        </select>
                        <input type="text" id="file-path" class="input" placeholder="/ruta/directorio">
                        <button class="btn btn-primary" onclick="browseFiles()">Navegar</button>
                    </div>
                </div>
            </div>

            <!-- Logs Page -->
            <div id="logs-page" class="page">
                <div class="page-actions">
                    <button class="btn btn-primary" onclick="refreshLogs()">🔄 Actualizar</button>
                </div>
                <div id="logs-container"></div>
            </div>
        </main>
    </div>

    <script src="assets/app.js"></script>
</body>
</html>
