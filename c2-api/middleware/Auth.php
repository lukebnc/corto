<?php
/**
 * Authentication Middleware
 */
require_once __DIR__ . '/../utils/JWT.php';

class Auth {
    
    /**
     * Get all request headers (compatible with all servers)
     */
    private static function getAllHeaders() {
        $headers = [];
        
        // Method 1: getallheaders()
        if (function_exists('getallheaders')) {
            $headers = getallheaders();
            if ($headers !== false && is_array($headers)) {
                return $headers;
            }
        }
        
        // Method 2: Parse from $_SERVER
        foreach ($_SERVER as $name => $value) {
            if (substr($name, 0, 5) == 'HTTP_') {
                $header_name = str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5)))));
                $headers[$header_name] = $value;
            }
        }
        
        return $headers;
    }
    
    /**
     * Verify JWT token from request headers
     */
    public static function verifyToken() {
        // ========== DEBUG MODE - REMOVER EN PRODUCCIÓN ==========
        $debug_mode = true; // Cambiar a false en producción
        
        if ($debug_mode) {
            $debug_info = [
                'method' => $_SERVER['REQUEST_METHOD'] ?? 'unknown',
                'uri' => $_SERVER['REQUEST_URI'] ?? 'unknown',
                'headers' => self::getAllHeaders(),
                'server_auth' => $_SERVER['HTTP_AUTHORIZATION'] ?? 'not set',
                'redirect_auth' => $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? 'not set'
            ];
            error_log("=== AUTH DEBUG ===");
            error_log(json_encode($debug_info, JSON_PRETTY_PRINT));
        }
        // ========================================================
        
        $headers = self::getAllHeaders();
        
        // Check for Authorization header (case-insensitive)
        $authHeader = null;
        foreach ($headers as $key => $value) {
            if (strtolower($key) === 'authorization') {
                $authHeader = $value;
                break;
            }
        }
        
        // Also check common server variables
        if (!$authHeader && isset($_SERVER['HTTP_AUTHORIZATION'])) {
            $authHeader = $_SERVER['HTTP_AUTHORIZATION'];
        }
        if (!$authHeader && isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
            $authHeader = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
        }
        
        if (!$authHeader) {
            http_response_code(401);
            echo json_encode([
                'error' => 'No authorization header',
                'debug' => $debug_mode ? [
                    'available_headers' => array_keys($headers),
                    'tip' => 'Make sure to send "Authorization: Bearer YOUR_TOKEN" header'
                ] : null
            ]);
            exit();
        }
        
        // Extract token from "Bearer <token>"
        $token = null;
        if (preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
            $token = trim($matches[1]);
        } else {
            // Si no tiene "Bearer ", intentar usar el header completo
            $token = trim(str_replace('Bearer', '', $authHeader));
        }
        
        if (empty($token)) {
            http_response_code(401);
            echo json_encode([
                'error' => 'No token provided',
                'received_header' => $authHeader
            ]);
            exit();
        }
        
        try {
            $payload = JWT::decode($token, SECRET_KEY);
            
            if (!$payload) {
                http_response_code(401);
                echo json_encode(['error' => 'Invalid token - decode returned null']);
                exit();
            }
            
            // Check expiration
            if (isset($payload['exp']) && $payload['exp'] < time()) {
                http_response_code(401);
                echo json_encode([
                    'error' => 'Token expired',
                    'expired_at' => date('Y-m-d H:i:s', $payload['exp']),
                    'current_time' => date('Y-m-d H:i:s')
                ]);
                exit();
            }
            
            return $payload;
            
        } catch (Exception $e) {
            http_response_code(401);
            echo json_encode([
                'error' => 'Invalid or expired token',
                'message' => $e->getMessage(),
                'token_preview' => substr($token, 0, 20) . '...'
            ]);
            exit();
        }
    }
    
    public static function hashPassword($password) {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
    }
    
    public static function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
}
?>