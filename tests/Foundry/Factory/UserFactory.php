<?php

declare(strict_types=1);

namespace App\Tests\Foundry\Factory;

use App\Domain\Entity\User;
use App\Domain\Enum\UserRoleEnum;
use Symfony\Component\PasswordHasher\Hasher\PasswordHasherFactoryInterface;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * The "password" attribute takes the plain password. The factory hashes it.
 *
 * @extends PersistentObjectFactory<User>
 */
final class UserFactory extends PersistentObjectFactory
{
    public function __construct(
        private readonly PasswordHasherFactoryInterface $hasherFactory,
    ) {
        parent::__construct();
    }

    public static function class(): string
    {
        return User::class;
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaults(): array
    {
        return [
            'email' => self::faker()->unique()->safeEmail(),
            'password' => 'password',
            'role' => UserRoleEnum::ADMIN,
        ];
    }

    protected function initialize(): static
    {
        return $this->beforeInstantiate(function (array $parameters): array {
            $parameters['password'] = $this->hasherFactory
                ->getPasswordHasher(User::class)
                ->hash($parameters['password']);

            return $parameters;
        });
    }
}
