<?php

declare(strict_types=1);

namespace App\Entities;

use DateTimeImmutable;

final class CompanyEntity
{
    private int $id;
    private string $name;
    private string $address;
    private string $phone;
    private string $email;
    private string $category;
    private DateTimeImmutable $createdAt;

    public function __construct(
        int $id,
        string $name,
        string $address,
        string $phone,
        string $email,
        string $category,
        DateTimeImmutable $createdAt
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->address = $address;
        $this->phone = $phone;
        $this->email = $email;
        $this->category = $category;
        $this->createdAt = $createdAt;
    }

    public static function fromRow(array $row): self
    {
        return new self(
            (int)$row['id'],
            (string)$row['name'],
            (string)$row['address'],
            (string)$row['phone'],
            (string)$row['email'],
            (string)$row['category'],
            new DateTimeImmutable((string)$row['created_at'])
        );
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getAddress(): string
    {
        return $this->address;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getCategory(): string
    {
        return $this->category;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }
}
