<?php
namespace Src\Controllers;

use Src\Helpers\Response;

class BaseController {
    protected array $cfg;

    public function __construct(array $cfg) {
        $this->cfg = $cfg;
    }

    protected function ok(array $data = [], int $code = 200): void {
        Response::json($data, $code);
    }

    protected function created(array $data = [], string $message = 'Resource created successfully'): void {
        Response::json([
            'message' => $message,
            'data' => $data
        ], 201);
    }

    protected function error(int $code, string $message, array $errors = []): void {
        Response::jsonError($code, $message, $errors);
    }

    protected function notFound(string $message = 'Resource not found'): void {
        $this->error(404, $message);
    }

    protected function unauthorized(string $message = 'Unauthorized access'): void {
        $this->error(401, $message);
    }

    protected function validationError(array $errors = [], string $message = 'Validation failed'): void {
        $this->error(422, $message, $errors);
    }

    // Helper untuk mendapatkan user ID dari JWT (jika menggunakan auth)
    protected function getUserId(): ?int {
        $headers = getallheaders();
        $authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? '';
        
        if (preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
            $token = $matches[1];
            // Decode JWT dan extract user ID
            // Implementasi tergantung library JWT Anda
        }
        
        return null;
    }
}