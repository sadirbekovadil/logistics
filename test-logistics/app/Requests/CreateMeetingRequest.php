<?php

declare(strict_types=1);

namespace App\Requests;

use App\Core\Request;
use App\Core\ValidationException;
use App\DTO\CreateMeetingDto;
use DateTime;

final class CreateMeetingRequest extends Request
{
    /** @return string[] */
    public function validate(): array
    {
        $errors = [];

        $companyId = $this->int('company_id');
        $title = $this->string('title');
        $scheduledAt = $this->string('scheduled_at');
        $type = $this->string('type');
        $employeeName = $this->string('employee_name');
        $details = $this->string('details');

        if ($companyId <= 0 || $title === '' || $scheduledAt === '' || $type === '' || $employeeName === '' || $details === '') {
            $errors[] = 'Заполните все поля';
            return $errors;
        }

        $dt = DateTime::createFromFormat('Y-m-d\\TH:i', $scheduledAt);
        if (!$dt) {
            $errors[] = 'Некорректный формат даты/времени';
            return $errors;
        }

        $now = new DateTime();
        if ($dt < $now) {
            $errors[] = 'Нельзя выбрать прошедшую дату/время';
        }

        $allowedType = ['call', 'meeting'];
        if (!in_array($type, $allowedType, true)) {
            $errors[] = 'Некорректный тип';
        }

        return $errors;
    }

    public function toDto(): CreateMeetingDto
    {
        $errors = $this->validate();
        if ($errors) {
            throw new ValidationException($errors);
        }

        $dt = DateTime::createFromFormat('Y-m-d\\TH:i', $this->string('scheduled_at'));

        return new CreateMeetingDto(
            $this->int('company_id'),
            $this->string('title'),
            $dt,
            $this->string('type'),
            $this->string('employee_name'),
            $this->string('details')
        );
    }
}
