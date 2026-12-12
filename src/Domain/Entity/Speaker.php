<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Contract\IdentifiableInterface;
use App\Domain\Contract\TimestampableInterface;
use App\Domain\Enum\SpeakerRoleEnum;
use App\Domain\Trait\TimestampTrait;
use App\Domain\Trait\UuidTrait;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity]
#[ORM\Table(name: 'speakers')]
class Speaker implements IdentifiableInterface, TimestampableInterface
{
    use UuidTrait;
    use TimestampTrait;

    public function __construct(
        #[ORM\Column]
        private string $firstName,
        #[ORM\Column]
        private string $lastName,
        #[ORM\Column(enumType: SpeakerRoleEnum::class)]
        private SpeakerRoleEnum $role,
        #[ORM\Column(nullable: true)]
        private ?string $handle = null,
        ?Uuid $id = null,
    ) {
        $this->id = $id ?? Uuid::v7();
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function getRole(): SpeakerRoleEnum
    {
        return $this->role;
    }

    public function getHandle(): ?string
    {
        return $this->handle;
    }

    public function update(string $firstName, string $lastName, SpeakerRoleEnum $role, ?string $handle): void
    {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->role = $role;
        $this->handle = $handle;
    }
}
