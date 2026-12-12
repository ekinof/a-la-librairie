<?php

declare(strict_types=1);

namespace App\Application\Handler;

use App\Application\DTO\BookFiltersDTO;
use App\Application\Query\GetBookFiltersQuery;
use App\Domain\Repository\BookRepositoryInterface;

/**
 * The selected type does not restrict the types, so that the client can replace it by another one.
 */
final readonly class GetBookFiltersHandler
{
    public function __construct(
        private BookRepositoryInterface $bookRepository,
    ) {
    }

    public function __invoke(GetBookFiltersQuery $query): BookFiltersDTO
    {
        return new BookFiltersDTO(
            $this->bookRepository->findCitedTypes($query->tags),
            $this->bookRepository->findCitedTags($query->type, $query->tags),
        );
    }
}
