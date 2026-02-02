<?php

declare(strict_types=1);

namespace App\DTO;

use DateTime;

final class CreateMeetingDto
{
    public int $companyId;
    public string $title;
    public DateTime $scheduledAt;
    public string $type;
    public string $employeeName;
    public string $details;

    public function __construct(int $companyId, string $title, DateTime $scheduledAt, string $type, string $employeeName, string $details)
    {
        $this->companyId = $companyId;
        $this->title = $title;
        $this->scheduledAt = $scheduledAt;
        $this->type = $type;
        $this->employeeName = $employeeName;
        $this->details = $details;
    }
}
