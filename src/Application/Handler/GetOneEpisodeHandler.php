<?php

declare(strict_types=1);

namespace App\Application\Handler;

use App\Application\DTO\EpisodeDetailsDTO;
use App\Application\Query\GetOneEpisodeQuery;
use App\Domain\Entity\Episode;
use App\Domain\Repository\EpisodeRepositoryInterface;

final readonly class GetOneEpisodeHandler
{
    public function __construct(
        private EpisodeRepositoryInterface $episodeRepository,
    ) {
    }

    /**
     * Returns null when no episode that is not deleted has this slug.
     */
    public function __invoke(GetOneEpisodeQuery $query): ?EpisodeDetailsDTO
    {
        $episode = $this->episodeRepository->findOneBySlug($query->slug);

        return $episode instanceof Episode ? EpisodeDetailsDTO::fromEntity($episode) : null;
    }
}
