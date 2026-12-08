<?php

declare(strict_types=1);

namespace App\Domain\Contract;

use DateTimeImmutable;

/**
 * TimestampListener sets the dates of the entities that implement this interface.
 * TimestampTrait provides the methods.
 */
interface TimestampableInterface
{
    public function markAsCreated(DateTimeImmutable $now): void;

    public function markAsUpdated(DateTimeImmutable $now): void;
}
