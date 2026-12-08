<?php

declare(strict_types=1);

namespace App\Application\Query;

/**
 * Gets the episode that has this slug, with its speakers and its books.
 */
final readonly class GetOneEpisodeQuery
{
    public function __construct(
        public string $slug,
    ) {
    }
}
