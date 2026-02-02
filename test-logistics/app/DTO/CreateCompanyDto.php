<?php

declare(strict_types=1);

namespace App\DTO;

final class CreateCompanyDto
{
    public string $name;
    public string $address;
    public string $phone;
    public string $email;
    public string $category;

    public function __construct(string $name, string $address, string $phone, string $email, string $category)
    {
        $this->name = $name;
        $this->address = $address;
        $this->phone = $phone;
        $this->email = $email;
        $this->category = $category;
    }
}
