<?php
namespace App\Models;

use PDO;

class UserRepository
{
    private PDO $db;

    public function __construct(array $dbConfig)
    {
        $dsn = "mysql:host={$dbConfig['host']};dbname={$dbConfig['name']};charset=utf8mb4";
        $this->db = new PDO($dsn, $dbConfig['user'], $dbConfig['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function createUser(string $name, string $email, string $password, string $role = 'user'): int
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare(
            "INSERT INTO users (name, email, password_hash, role) VALUES (:name, :email, :hash, :role)"
        );
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'hash' => $hash,
            'role' => $role,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function findAll(): array
    {
        return $this->db->query("SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC")->fetchAll();
    }
}