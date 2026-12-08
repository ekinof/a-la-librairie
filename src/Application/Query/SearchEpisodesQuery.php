<?php

declare(strict_types=1);

namespace App\Application\Query;

use DateTimeImmutable;

/**
 * Searches the episodes that are not deleted, the most recent first.
 * A null criterion does not filter.
 */
final readonly class SearchEpisodesQuery extends PaginatedQuery
{
    /**
     * @param ?string $title A text to find in the title, without case
     * @param ?DateTimeImmutable $dateFrom The first date of the period, included
     * @param ?DateTimeImmutable $dateTo The last date of the period, included
     */
    public function __construct(
        int $page = 1,
        int $limit = self::MAX_LIMIT,
        public ?string $title = null,
        public ?DateTimeImmutable $dateFrom = null,
        public ?DateTimeImmutable $dateTo = null,
    ) {
        parent::__construct($page, $limit);
    }
}
