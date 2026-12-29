<?php

declare(strict_types=1);

namespace App\Entity;

use DateTimeImmutable;
use DateMalformedStringException;
use MiniPersistence\EntityInterface;
use MiniPersistence\EntityTrait;

final class ToDo implements EntityInterface
{
    use EntityTrait;

    private string $title;
    private ?string $description = null;
    private bool $done = false;
    private string $created_at;
    private ?string $updated_at = null;

    public function __construct()
    {
        $this->created_at ??= (new DateTimeImmutable())->format('Y-m-d H:i:s');
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    public function isDone(): bool
    {
        return $this->done;
    }

    public function setDone(bool $done): void
    {
        $this->done = $done;
    }

    /** @throws DateMalformedStringException */
    public function getCreatedAt(): DateTimeImmutable
    {
        return new DateTimeImmutable($this->created_at);
    }

    public function setCreatedAt(DateTimeImmutable $createdAt): void
    {
        $this->created_at = $createdAt->format('Y-m-d H:i:s');
    }

    /** @throws DateMalformedStringException */
    public function getUpdatedAt(): ?DateTimeImmutable
    {
        return $this->updated_at === null ? null : new DateTimeImmutable($this->updated_at);
    }

    public function setUpdatedAt(?DateTimeImmutable $updatedAt): void
    {
        $this->updated_at = $updatedAt?->format('Y-m-d H:i:s');
    }
}