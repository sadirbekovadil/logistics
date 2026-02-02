<?php

declare(strict_types=1);

namespace App\Entities;

use DateTimeImmutable;

final class MeetingEntity
{
    private int $id;
    private int $companyId;
    private string $title;
    private DateTimeImmutable $scheduledAt;
    private string $status;
    private string $type;
    private string $employeeName;
    private string $details;
    private DateTimeImmutable $createdAt;

    public function __construct(
        int $id,
        int $companyId,
        string $title,
        DateTimeImmutable $scheduledAt,
        string $status,
        string $type,
        string $employeeName,
        string $details,
        DateTimeImmutable $createdAt
    ) {
        $this->id = $id;
        $this->companyId = $companyId;
        $this->title = $title;
        $this->scheduledAt = $scheduledAt;
        $this->status = $status;
        $this->type = $type;
        $this->employeeName = $employeeName;
        $this->details = $details;
        $this->createdAt = $createdAt;
    }

    public static function fromRow(array $row): self
    {
        return new self(
            (int)$row['id'],
            (int)$row['company_id'],
            (string)$row['title'],
            new DateTimeImmutable((string)$row['scheduled_at']),
            (string)$row['status'],
            (string)$row['type'],
            (string)$row['employee_name'],
            (string)$row['details'],
            new DateTimeImmutable((string)$row['created_at'])
        );
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getCompanyId(): int
    {
        return $this->companyId;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getScheduledAt(): DateTimeImmutable
    {
        return $this->scheduledAt;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getEmployeeName(): string
    {
        return $this->employeeName;
    }

    public function getDetails(): string
    {
        return $this->details;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }
}
