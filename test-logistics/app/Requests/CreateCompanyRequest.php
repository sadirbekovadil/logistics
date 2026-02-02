<?php

declare(strict_types=1);

namespace App\Requests;

use App\Core\Request;
use App\Core\ValidationException;
use App\DTO\CreateCompanyDto;

final class CreateCompanyRequest extends Request
{
    /** @return string[] */
    public function validate(): array
    {
        $errors = [];

        $name = $this->string('name');
        $address = $this->string('address');
        $phone = $this->string('phone');
        $email = $this->string('email');
        $category = $this->string('category');

        if ($name === '' || $address === '' || $phone === '' || $category === '') {
            $errors[] = 'Заполните обязательные поля';
        }

        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Некорректный email компании';
        }

        return $errors;
    }

    public function toDto(): CreateCompanyDto
    {
        $errors = $this->validate();
        if ($errors) {
            throw new ValidationException($errors);
        }

        return new CreateCompanyDto(
            $this->string('name'),
            $this->string('address'),
            $this->string('phone'),
            $this->string('email'),
            $this->string('category')
        );
    }
}
