<?php

declare(strict_types=1);

namespace App\Application\Handler;

use App\Application\DTO\EpisodeDetailsDTO;
use App\Application\DTO\PageDTO;
use App\Application\Query\SearchEpisodesQuery;
use App\Domain\Repository\EpisodeRepositoryInterface;

final readonly class SearchEpisodesHandler
{
    public function __construct(
        private EpisodeRepositoryInterface $episodeRepository,
    ) {
    }

    /**
     * @return PageDTO<EpisodeDetailsDTO>
     */
    public function __invoke(SearchEpisodesQuery $query): PageDTO
    {
        $episodes = $this->episodeRepository->search(
            $query->title,
            $query->dateFrom,
            $query->dateTo,
            $query->offset(),
            $query->limit,
        );

        return new PageDTO(
            array_map(EpisodeDetailsDTO::fromEntity(...), $episodes),
            $query->page,
            $query->limit,
            $this->episodeRepository->countSearch($query->title, $query->dateFrom, $query->dateTo),
        );
    }
}
