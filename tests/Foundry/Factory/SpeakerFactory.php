<?php

declare(strict_types=1);

namespace App\Tests\Foundry\Factory;

use App\Domain\Entity\Speaker;
use App\Domain\Enum\SpeakerRoleEnum;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Speaker>
 */
final class SpeakerFactory extends PersistentObjectFactory
{
    public static function class(): string
    {
        return Speaker::class;
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaults(): array
    {
        return [
            'firstName' => self::faker()->firstName(),
            'lastName' => self::faker()->lastName(),
            'role' => SpeakerRoleEnum::GUEST,
            'handle' => self::faker()->optional()->passthrough('@' . self::faker()->unique()->userName()),
        ];
    }
}
