<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Contract\IdentifiableInterface;
use App\Domain\Contract\TimestampableInterface;
use App\Domain\Enum\UserRoleEnum;
use App\Domain\Trait\TimestampTrait;
use App\Domain\Trait\UuidTrait;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Uid\Uuid;

// TODO: no feature uses this entity yet. The firewall has no login method:
// add one when a page of the app needs a logged-in user.
// "user" is a reserved word in PostgreSQL.
// The parentheses around the WHERE clause match what PostgreSQL returns, so that the schema
// diff stays empty: https://github.com/doctrine/dbal/issues/3780
#[ORM\Entity]
#[ORM\Table(name: 'users')]
#[ORM\UniqueConstraint(name: 'uniq_users_email', columns: ['email'], options: ['where' => '(deleted_at IS NULL)'])]
class User implements IdentifiableInterface, TimestampableInterface, UserInterface, PasswordAuthenticatedUserInterface
{
    use UuidTrait;
    use TimestampTrait;

    /**
     * @param non-empty-string $email
     * @param string $password The hashed password
     */
    public function __construct(
        #[ORM\Column(length: 180)]
        private string $email,
        #[ORM\Column]
        private string $password,
        #[ORM\Column(enumType: UserRoleEnum::class)]
        private UserRoleEnum $role,
    ) {
        $this->id = Uuid::v7();
    }

    /**
     * @return non-empty-string
     */
    public function getEmail(): string
    {
        return $this->email;
    }

    /**
     * @return non-empty-string
     */
    public function getUserIdentifier(): string
    {
        return $this->email;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function getRole(): UserRoleEnum
    {
        return $this->role;
    }

    /**
     * @return list<string>
     */
    public function getRoles(): array
    {
        return [$this->role->toSecurityRole()];
    }

    /**
     * Stores a checksum of the password hash in the session instead of the hash.
     * A password change still logs out the other sessions.
     *
     * @return array<string, mixed>
     */
    public function __serialize(): array
    {
        $data = (array) $this;
        $data["\0" . self::class . "\0password"] = hash('crc32c', $this->password);

        return $data;
    }
}
