<?php

declare(strict_types=1);

namespace App\Requests;

use App\Core\Request;
use App\Core\ValidationException;
use App\DTO\RegisterDto;

final class RegisterRequest extends Request
{
    /** @return string[] */
    public function validate(): array
    {
        $errors = [];

        $email = $this->string('email');
        $fullName = $this->string('full_name');
        $password = (string)($this->data['password'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Некорректный email';
        }

        if ($fullName === '') {
            $errors[] = 'Имя и фамилия обязательны';
        }

        if (strlen($password) < 8) {
            $errors[] = 'Пароль должен быть минимум 8 символов';
        }

        return $errors;
    }

    public function toDto(): RegisterDto
    {
        $errors = $this->validate();
        if ($errors) {
            throw new ValidationException($errors);
        }

        return new RegisterDto(
            $this->string('email'),
            $this->string('full_name'),
            (string)($this->data['password'] ?? '')
        );
    }
}
