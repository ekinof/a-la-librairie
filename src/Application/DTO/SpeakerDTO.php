<?php

declare(strict_types=1);

namespace App\Application\DTO;

use App\Domain\Entity\Speaker;

final readonly class SpeakerDTO
{
    public function __construct(
        public string $id,
        public string $firstName,
        public string $lastName,
        public string $role,
        public ?string $handle,
    ) {
    }

    public static function fromEntity(Speaker $speaker): self
    {
        return new self(
            $speaker->getId()->toRfc4122(),
            $speaker->getFirstName(),
            $speaker->getLastName(),
            $speaker->getRole()->value,
            $speaker->getHandle(),
        );
    }
}
