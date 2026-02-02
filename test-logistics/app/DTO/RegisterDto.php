<?php

declare(strict_types=1);

namespace App\DTO;

final class RegisterDto
{
    public string $email;
    public string $fullName;
    public string $password;

    public function __construct(string $email, string $fullName, string $password)
    {
        $this->email = $email;
        $this->fullName = $fullName;
        $this->password = $password;
    }
}
