<?php

declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Entity\Book;
use App\Domain\Entity\Episode;
use DateTimeImmutable;

interface EpisodeRepositoryInterface
{
    /**
     * Returns the episode that has this slug and is not deleted, with its speakers and its books.
     */
    public function findOneBySlug(string $slug): ?Episode;

    /**
     * Returns the episodes that are not deleted, the most recent first.
     * A null criterion does not filter.
     *
     * @param ?string $title A text to find in the title, without case
     * @param ?DateTimeImmutable $dateFrom The first date of the period, included
     * @param ?DateTimeImmutable $dateTo The last date of the period, included
     *
     * @return list<Episode>
     */
    public function search(
        ?string $title,
        ?DateTimeImmutable $dateFrom,
        ?DateTimeImmutable $dateTo,
        int $offset,
        int $limit,
    ): array;

    /**
     * Counts the episodes that search() finds over all the pages.
     */
    public function countSearch(?string $title, ?DateTimeImmutable $dateFrom, ?DateTimeImmutable $dateTo): int;

    /**
     * Returns, for each book, the episodes that are not deleted and that cite it, the most recent first.
     * The keys are the ids of the books in RFC 4122 format. A book that no episode cites has no key.
     *
     * @param list<Book> $books
     *
     * @return array<string, list<Episode>>
     */
    public function findCitingEpisodes(array $books): array;
}
