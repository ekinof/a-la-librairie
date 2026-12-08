<?php

declare(strict_types=1);

namespace App\Application\Episode;

use App\Domain\Repository\EpisodeRepository;

final readonly class ListEpisodes
{
    public function __construct(
        private EpisodeRepository $episodeRepository,
    ) {
    }

    /**
     * @return list<EpisodeView>
     */
    public function __invoke(): array
    {
        return array_map(EpisodeView::fromEntity(...), $this->episodeRepository->findLatest());
    }
}
