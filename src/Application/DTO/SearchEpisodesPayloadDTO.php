<?php

declare(strict_types=1);

namespace App\Application\DTO;

use App\Application\Query\PaginatedQuery;
use App\Application\Query\SearchEpisodesQuery;
use DateTimeImmutable;
use Symfony\Component\Serializer\Attribute\Context;
use Symfony\Component\Serializer\Normalizer\DateTimeNormalizer;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * The criteria of an episode search, as the client sends them.
 * The dates use the Y-m-d format. "!" sets the time to midnight instead of the current time.
 */
final readonly class SearchEpisodesPayloadDTO extends PaginatedPayloadDTO
{
    public function __construct(
        int $page = 1,
        int $limit = PaginatedQuery::MAX_LIMIT,
        // Two characters at least, so that "IA" is a valid search.
        // assets/components/EpisodeSearch.vue has the same limit.
        #[Assert\Length(min: 2, max: 255, normalizer: 'trim')]
        public ?string $title = null,
        #[Context([DateTimeNormalizer::FORMAT_KEY => '!Y-m-d'])]
        public ?DateTimeImmutable $dateFrom = null,
        #[Context([DateTimeNormalizer::FORMAT_KEY => '!Y-m-d'])]
        #[Assert\GreaterThanOrEqual(propertyPath: 'dateFrom')]
        public ?DateTimeImmutable $dateTo = null,
    ) {
        parent::__construct($page, $limit);
    }

    public function toQuery(): SearchEpisodesQuery
    {
        return new SearchEpisodesQuery($this->page, $this->limit, $this->title, $this->dateFrom, $this->dateTo);
    }
}
