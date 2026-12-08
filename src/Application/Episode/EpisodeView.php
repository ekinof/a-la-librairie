<?php

declare(strict_types=1);

namespace App\Application\Episode;

use App\Domain\Entity\Episode;

/**
 * The episode as the API returns it. assets/types/episode.ts mirrors this class.
 */
final readonly class EpisodeView
{
    public function __construct(
        public string $id,
        public string $title,
        public string $shortTitle,
        public string $slug,
        public string $date,
        public string $podcast,
    ) {
    }

    public static function fromEntity(Episode $episode): self
    {
        return new self(
            $episode->getId()->toRfc4122(),
            $episode->getTitle(),
            $episode->getShortTitle(),
            $episode->getSlug(),
            $episode->getDate()->format('Y-m-d'),
            $episode->getPodcast()->getName(),
        );
    }
}
