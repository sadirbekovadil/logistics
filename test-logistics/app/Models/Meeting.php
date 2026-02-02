<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\DB;
use App\Entities\MeetingEntity;
use PDO;

final class Meeting
{
    public static function findById(int $id, ?array $config = null): ?MeetingEntity
    {
        $pdo = DB::pdo($config);
        $stmt = $pdo->prepare(
            'SELECT id, company_id, title, scheduled_at, status, type, employee_name, details, created_at
             FROM meetings
             WHERE id = :id
             LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? MeetingEntity::fromRow($row) : null;
    }

    public static function create(array $data, ?array $config = null): int
    {
        $pdo = DB::pdo($config);
        $stmt = $pdo->prepare(
            'INSERT INTO meetings (company_id, title, scheduled_at, status, type, employee_name, details, created_at)
             VALUES (:company_id, :title, :scheduled_at, :status, :type, :employee_name, :details, NOW())'
        );
        $stmt->execute([
            'company_id' => $data['company_id'],
            'title' => $data['title'],
            'scheduled_at' => $data['scheduled_at'],
            'status' => $data['status'],
            'type' => $data['type'],
            'employee_name' => $data['employee_name'],
            'details' => $data['details'],
        ]);

        return (int)$pdo->lastInsertId();
    }

    /** @return MeetingEntity[] */
    public static function findByCompanyId(int $companyId, ?array $config = null): array
    {
        $pdo = DB::pdo($config);
        $stmt = $pdo->prepare(
            'SELECT id, company_id, title, scheduled_at, status, type, employee_name, details, created_at
             FROM meetings
             WHERE company_id = :company_id
             ORDER BY created_at DESC'
        );
        $stmt->execute(['company_id' => $companyId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $items = [];
        foreach ($rows as $row) {
            $items[] = MeetingEntity::fromRow($row);
        }

        return $items;
    }

    public static function updateStatus(int $id, string $status, ?array $config = null): bool
    {
        $pdo = DB::pdo($config);
        $stmt = $pdo->prepare('UPDATE meetings SET status = :status WHERE id = :id');
        $stmt->execute([
            'status' => $status,
            'id' => $id,
        ]);

        return $stmt->rowCount() > 0;
    }

    public static function updateScheduledToInProgress(?array $config = null): int
    {
        $pdo = DB::pdo($config);
        $stmt = $pdo->prepare(
            "UPDATE meetings
             SET status = 'in_progress'
             WHERE status = 'scheduled'
               AND scheduled_at <= NOW()"
        );
        $stmt->execute();

        return (int)$stmt->rowCount();
    }
}
