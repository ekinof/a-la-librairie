<?php

declare(strict_types=1);

namespace App\Domain\Trait;

use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;

/**
 * The class that uses this trait implements TimestampableInterface,
 * so that TimestampListener sets the dates.
 */
trait TimestampTrait
{
    #[ORM\Column]
    private DateTimeImmutable $createdAt;

    #[ORM\Column]
    private DateTimeImmutable $updatedAt;

    #[ORM\Column(nullable: true)]
    private ?DateTimeImmutable $deletedAt = null;

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function getDeletedAt(): ?DateTimeImmutable
    {
        return $this->deletedAt;
    }

    public function isDeleted(): bool
    {
        return $this->deletedAt instanceof DateTimeImmutable;
    }

    public function markAsCreated(DateTimeImmutable $now): void
    {
        $this->createdAt = $now;
        $this->updatedAt = $now;
    }

    public function markAsUpdated(DateTimeImmutable $now): void
    {
        $this->updatedAt = $now;
    }

    public function delete(DateTimeImmutable $now): void
    {
        $this->deletedAt = $now;
    }
}
