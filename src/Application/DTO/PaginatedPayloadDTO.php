<?php

declare(strict_types=1);

namespace App\Application\DTO;

use App\Application\Query\PaginatedQuery;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * The pagination of a search payload.
 */
abstract readonly class PaginatedPayloadDTO
{
    public function __construct(
        #[Assert\Range(min: 1, max: PaginatedQuery::MAX_PAGE)]
        public int $page = 1,
        #[Assert\Range(min: 1, max: PaginatedQuery::MAX_LIMIT)]
        public int $limit = PaginatedQuery::MAX_LIMIT,
    ) {
    }
}
