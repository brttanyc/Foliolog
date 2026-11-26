<?php
// app/Core/Auth.php
namespace App\Core;

class Auth
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function login(array $user): void
    {
        self::start();
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];
    }

    public static function logout(): void
    {
        self::start();
        $_SESSION = [];
        session_destroy();
    }

    public static function user(): ?array
    {
        self::start();
        return $_SESSION['user'] ?? null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function requireRole(string $role): void
    {
        $user = self::user();
        if (!$user) {
            header("Location: ./login");
            exit;
        }
        if ($user['role'] !== $role) {
            http_response_code(403);
            echo "403 - Akses ditolak untuk role ini.";
            exit;
        }
    }
}