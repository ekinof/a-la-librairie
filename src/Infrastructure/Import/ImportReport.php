<?php

declare(strict_types=1);

namespace App\Infrastructure\Import;

final readonly class ImportReport
{
    /**
     * @param array<string, array{created: int, updated: int}> $counts  the counts by type: speakers, books...
     * @param list<string>                                    $deleted the rows of the data that are deleted in the
     *                                                                  database, as "type id"
     */
    public function __construct(
        public array $counts,
        public array $deleted = [],
    ) {
    }

    public function hasChanges(): bool
    {
        return array_any($this->counts, fn(array $count): bool => $count['created'] > 0 || $count['updated'] > 0);
    }
}
