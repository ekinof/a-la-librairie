<?php

declare(strict_types=1);

namespace App\Tests\Foundry\Factory;

use App\Domain\Entity\Episode;
use DateTimeImmutable;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Episode>
 */
final class EpisodeFactory extends PersistentObjectFactory
{
    public static function class(): string
    {
        return Episode::class;
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaults(): array
    {
        $title = rtrim(self::faker()->sentence(5), '.');

        return [
            'podcast' => PodcastFactory::new(),
            'title' => $title,
            'shortTitle' => sprintf(
                'S%02dE%02d',
                self::faker()->numberBetween(1, 9),
                self::faker()->unique()->numberBetween(1, 99),
            ),
            'slug' => self::faker()->unique()->slug(),
            'youtubeUrl' => 'https://www.youtube.com/watch?v=' . self::faker()->unique()->regexify('[A-Za-z0-9_-]{11}'),
            'date' => DateTimeImmutable::createFromMutable(self::faker()->dateTimeBetween('-2 years')),
            'location' => self::faker()->optional()->city(),
        ];
    }
}
