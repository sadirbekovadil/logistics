<?php

declare(strict_types=1);

namespace App\Entities;

final class UserEntity
{
    private int $id;
    private string $email;
    private string $fullName;
    private ?string $passwordHash;

    public function __construct(int $id, string $email, string $fullName, ?string $passwordHash)
    {
        $this->id = $id;
        $this->email = $email;
        $this->fullName = $fullName;
        $this->passwordHash = $passwordHash;
    }

    public static function fromRow(array $row): self
    {
        return new self(
            (int)$row['id'],
            (string)$row['email'],
            (string)$row['full_name'],
            array_key_exists('password_hash', $row) ? (string)$row['password_hash'] : null
        );
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getFullName(): string
    {
        return $this->fullName;
    }

    public function getPasswordHash(): ?string
    {
        return $this->passwordHash;
    }
}
