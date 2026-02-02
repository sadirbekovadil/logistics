<?php

declare(strict_types=1);

namespace App\Requests;

use App\Core\Request;
use App\Core\ValidationException;
use App\DTO\LoginDto;

final class LoginRequest extends Request
{
    /** @return string[] */
    public function validate(): array
    {
        $errors = [];

        $email = $this->string('email');
        $password = (string)($this->data['password'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Некорректный email';
        }

        if (strlen($password) < 8) {
            $errors[] = 'Пароль должен быть минимум 8 символов';
        }

        return $errors;
    }

    public function toDto(): LoginDto
    {
        $errors = $this->validate();
        if ($errors) {
            throw new ValidationException($errors);
        }

        return new LoginDto(
            $this->string('email'),
            (string)($this->data['password'] ?? '')
        );
    }
}
