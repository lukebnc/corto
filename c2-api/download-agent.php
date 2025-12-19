<?php
/**
 * Descargar Agente PHP
 */

$agentPath = __DIR__ . '/../agent.php';

if (!file_exists($agentPath)) {
    http_response_code(404);
    die('Agente no encontrado');
}

// Headers para descarga
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="agent.php"');
header('Content-Length: ' . filesize($agentPath));

readfile($agentPath);
exit();
?>
