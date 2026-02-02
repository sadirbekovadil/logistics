<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\DB;
use App\Entities\UserEntity;
use PDO;

final class User
{
    public static function findByEmail(string $email, ?array $config = null): ?UserEntity
    {
        $pdo = DB::pdo($config);
        $stmt = $pdo->prepare('SELECT id, email, full_name, password_hash FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? UserEntity::fromRow($row) : null;
    }

    public static function create(string $email, string $fullName, string $passwordHash, ?array $config = null): int
    {
        $pdo = DB::pdo($config);
        $stmt = $pdo->prepare('INSERT INTO users (email, full_name, password_hash, created_at) VALUES (:email, :full_name, :password_hash, NOW())');
        $stmt->execute([
            'email' => $email,
            'full_name' => $fullName,
            'password_hash' => $passwordHash,
        ]);

        return (int)$pdo->lastInsertId();
    }

    public static function findById(int $id, ?array $config = null): ?UserEntity
    {
        $pdo = DB::pdo($config);
        $stmt = $pdo->prepare('SELECT id, email, full_name FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? UserEntity::fromRow($row) : null;
    }
}
