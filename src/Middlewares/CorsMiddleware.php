<?php
namespace Src\Middlewares;

class CorsMiddleware {
    public static function handle(array $cfg) {
        $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
        $allowed = $cfg['app']['allowed_origins'] ?? [];

        // Security: Always set Vary header
        header('Vary: Origin');

        // Handle allowed origins
        if ($origin && $allowed && in_array($origin, $allowed, true)) {
            header('Access-Control-Allow-Origin: ' . $origin);
            header('Access-Control-Allow-Credentials: true');
        } else {
            // Jika origin tidak diizinkan, jangan set credentials
            header('Access-Control-Allow-Origin: *');
        }

        // Set headers untuk preflight dan actual requests
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Max-Age: 86400'); // Cache preflight 24 jam
        
        // Security headers tambahan
        header('Access-Control-Expose-Headers: Authorization');
    }
}