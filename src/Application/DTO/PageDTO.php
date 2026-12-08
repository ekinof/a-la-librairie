<?php

declare(strict_types=1);

namespace App\Application\DTO;

/**
 * A page of search results. total counts the results of all the pages.
 *
 * @template T of object
 */
final readonly class PageDTO
{
    /**
     * @param list<T> $items
     */
    public function __construct(
        public array $items,
        public int $page,
        public int $limit,
        public int $total,
    ) {
    }
}
