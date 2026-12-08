<?php

declare(strict_types=1);

namespace App\Tests\Infrastructure\Persistence\Doctrine;

use App\Domain\Entity\User;
use App\Domain\Enum\UserRoleEnum;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Clock\Test\ClockSensitiveTrait;

final class UserPersistenceTest extends KernelTestCase
{
    use ClockSensitiveTrait;

    private EntityManagerInterface $entityManager;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->entityManager = self::getContainer()->get(EntityManagerInterface::class);
        $this->entityManager->getConnection()->beginTransaction();
    }

    protected function tearDown(): void
    {
        $this->entityManager->getConnection()->rollBack();
        parent::tearDown();
    }

    public function testCreationSetsCreatedAtAndUpdatedAt(): void
    {
        self::mockTime('2026-12-08 10:00:00');
        $user = new User('admin@example.com', 'hash', UserRoleEnum::ADMIN);

        $this->entityManager->persist($user);
        $this->entityManager->flush();

        self::assertEquals(new \DateTimeImmutable('2026-12-08 10:00:00'), $user->getCreatedAt());
        self::assertEquals(new \DateTimeImmutable('2026-12-08 10:00:00'), $user->getUpdatedAt());
    }

    public function testAnUpdateChangesUpdatedAtOnly(): void
    {
        self::mockTime('2026-12-08 10:00:00');
        $user = new User('admin@example.com', 'hash', UserRoleEnum::ADMIN);
        $this->entityManager->persist($user);
        $this->entityManager->flush();

        self::mockTime('2026-12-09 11:00:00');
        $user->delete(new \DateTimeImmutable('2026-12-09 11:00:00'));
        $this->entityManager->flush();
        $this->entityManager->clear();

        $reloaded = $this->entityManager->find(User::class, $user->getId());
        self::assertInstanceOf(User::class, $reloaded);
        self::assertEquals(new \DateTimeImmutable('2026-12-08 10:00:00'), $reloaded->getCreatedAt());
        self::assertEquals(new \DateTimeImmutable('2026-12-09 11:00:00'), $reloaded->getUpdatedAt());
    }

    public function testADeletedUserDoesNotBlockItsEmail(): void
    {
        $deleted = new User('admin@example.com', 'hash', UserRoleEnum::ADMIN);
        $deleted->delete(new \DateTimeImmutable());
        $this->entityManager->persist($deleted);
        $this->entityManager->persist(new User('admin@example.com', 'hash', UserRoleEnum::ADMIN));

        $this->entityManager->flush();

        $this->expectNotToPerformAssertions();
    }

    public function testTwoActiveUsersCannotShareAnEmail(): void
    {
        $this->entityManager->persist(new User('admin@example.com', 'hash', UserRoleEnum::ADMIN));
        $this->entityManager->persist(new User('admin@example.com', 'hash', UserRoleEnum::ADMIN));

        $this->expectException(UniqueConstraintViolationException::class);

        $this->entityManager->flush();
    }
}
