<?php

declare(strict_types=1);

namespace App\Tests\Infrastructure\Security;

use App\Domain\Entity\User;
use App\Domain\Enum\UserRoleEnum;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Security\Core\Exception\UserNotFoundException;
use Symfony\Component\Security\Core\User\UserProviderInterface;

final class ActiveUserProviderTest extends KernelTestCase
{
    private EntityManagerInterface $entityManager;

    private UserProviderInterface $provider;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->entityManager = self::getContainer()->get(EntityManagerInterface::class);
        $this->entityManager->getConnection()->beginTransaction();
        $this->provider = self::getContainer()->get('security.user.provider.concrete.app_user_provider');
    }

    protected function tearDown(): void
    {
        $this->entityManager->getConnection()->rollBack();
        parent::tearDown();
    }

    public function testItLoadsAUserByEmail(): void
    {
        $user = $this->createUser('admin@example.com');

        self::assertSame($user, $this->provider->loadUserByIdentifier('admin@example.com'));
    }

    public function testItDoesNotLoadADeletedUser(): void
    {
        $this->createUser('admin@example.com', deleted: true);

        $this->expectException(UserNotFoundException::class);

        $this->provider->loadUserByIdentifier('admin@example.com');
    }

    public function testItLoadsTheActiveUserWhenADeletedUserHadTheSameEmail(): void
    {
        $this->createUser('admin@example.com', deleted: true);
        $active = $this->createUser('admin@example.com');

        self::assertSame($active, $this->provider->loadUserByIdentifier('admin@example.com'));
    }

    public function testItDoesNotRefreshAUserDeletedSinceTheLogin(): void
    {
        $user = $this->createUser('admin@example.com');
        $user->delete(new DateTimeImmutable());
        $this->entityManager->flush();

        $this->expectException(UserNotFoundException::class);

        $this->provider->refreshUser($user);
    }

    public function testItRefreshesTheUserOfTheSessionFromTheDatabase(): void
    {
        $user = $this->createUser('admin@example.com');
        $this->entityManager->clear();

        $fresh = $this->provider->refreshUser(unserialize(serialize($user)));

        self::assertNotSame($user, $fresh);
        self::assertTrue($user->getId()->equals($fresh->getId()));
    }

    private function createUser(string $email, bool $deleted = false): User
    {
        $user = new User($email, 'hash', UserRoleEnum::ADMIN);
        if ($deleted) {
            $user->delete(new DateTimeImmutable());
        }
        $this->entityManager->persist($user);
        $this->entityManager->flush();

        return $user;
    }
}
