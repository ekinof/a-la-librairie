<?php

declare(strict_types=1);

namespace App\Application\Query;

/**
 * The parent of the search queries. A page holds at most MAX_LIMIT items.
 */
abstract readonly class PaginatedQuery
{
    public const int MAX_LIMIT = 50;

    // Far more pages than the app has, and small enough for offset() to stay an integer.
    public const int MAX_PAGE = 1_000_000;

    public function __construct(
        public int $page = 1,
        public int $limit = self::MAX_LIMIT,
    ) {
    }

    public function offset(): int
    {
        return ($this->page - 1) * $this->limit;
    }
}
