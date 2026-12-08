<?php

declare(strict_types=1);

namespace App\Tests\Domain\Entity;

use App\Domain\Entity\User;
use App\Domain\Enum\UserRoleEnum;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\UuidV7;

final class UserTest extends TestCase
{
    public function testItHasAUuidV7(): void
    {
        $user = new User('admin@example.com', 'hash', UserRoleEnum::ADMIN);

        self::assertInstanceOf(UuidV7::class, $user->getId());
    }

    public function testTheAdminRoleIsMappedToRoleAdmin(): void
    {
        $user = new User('admin@example.com', 'hash', UserRoleEnum::ADMIN);

        self::assertSame(['ROLE_ADMIN'], $user->getRoles());
    }

    public function testTheEmailIsTheUserIdentifier(): void
    {
        $user = new User('admin@example.com', 'hash', UserRoleEnum::ADMIN);

        self::assertSame('admin@example.com', $user->getUserIdentifier());
    }

    public function testTheSessionDoesNotStoreThePasswordHash(): void
    {
        $user = new User('admin@example.com', 'hash', UserRoleEnum::ADMIN);

        $unserialized = unserialize(serialize($user));

        self::assertInstanceOf(User::class, $unserialized);
        self::assertSame(hash('crc32c', 'hash'), $unserialized->getPassword());
    }

    public function testDeleteSetsTheDeletionDate(): void
    {
        $user = new User('admin@example.com', 'hash', UserRoleEnum::ADMIN);
        $now = new \DateTimeImmutable('2026-12-08 10:00:00');

        $user->delete($now);

        self::assertTrue($user->isDeleted());
        self::assertSame($now, $user->getDeletedAt());
    }
}
