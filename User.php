<?php
// app/Models/User.php
namespace App\Models;

use App\Core\Database;
use PDO;

class User
{
    private PDO $db;

    public function __construct(array $dbConfig)
    {
        $this->db = Database::getConnection($dbConfig);
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $name, string $email, string $password, string $role = 'user'): bool
    {
        if ($this->findByEmail($email)) {
            return false;
        }
        $stmt = $this->db->prepare(
            "INSERT INTO users (name, email, password_hash, role) VALUES (:name, :email, :hash, :role)"
        );
        return $stmt->execute([
            'name' => $name,
            'email' => $email,
            'hash' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role,
        ]);
    }

    public function allUsers(): array
    {
        $stmt = $this->db->query("SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }
}