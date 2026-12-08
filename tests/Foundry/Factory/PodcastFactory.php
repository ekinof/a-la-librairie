<?php

declare(strict_types=1);

namespace App\Tests\Foundry\Factory;

use App\Domain\Entity\Podcast;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Podcast>
 */
final class PodcastFactory extends PersistentObjectFactory
{
    public static function class(): string
    {
        return Podcast::class;
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaults(): array
    {
        return [
            'name' => self::faker()->words(3, true),
            'youtubeUrl' => 'https://www.youtube.com/@' . self::faker()->unique()->userName(),
        ];
    }
}
