<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\DB;
use App\Entities\CompanyEntity;
use PDO;

final class Company
{
    public static function create(array $data, ?array $config = null): int
    {
        $pdo = DB::pdo($config);
        $stmt = $pdo->prepare('INSERT INTO companies (name, address, phone, email, category, created_at) VALUES (:name, :address, :phone, :email, :category, NOW())');
        $stmt->execute([
            'name' => $data['name'],
            'address' => $data['address'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'category' => $data['category'],
        ]);

        return (int)$pdo->lastInsertId();
    }

    /** @return CompanyEntity[] */
    public static function all(?array $config = null): array
    {
        $pdo = DB::pdo($config);
        $stmt = $pdo->query('SELECT id, name, address, phone, email, category, created_at FROM companies ORDER BY created_at DESC');
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $items = [];
        foreach ($rows as $row) {
            $items[] = CompanyEntity::fromRow($row);
        }

        return $items;
    }

    public static function findById(int $id, ?array $config = null): ?CompanyEntity
    {
        $pdo = DB::pdo($config);
        $stmt = $pdo->prepare('SELECT id, name, address, phone, email, category, created_at FROM companies WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? CompanyEntity::fromRow($row) : null;
    }
}
