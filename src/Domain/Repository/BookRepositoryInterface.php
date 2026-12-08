<?php

declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Entity\Book;

interface BookRepositoryInterface
{
    /**
     * Returns the books that are not deleted and that an episode that is not deleted cites.
     * The book that an episode cited last comes first, then the order is by title.
     *
     * @return list<Book>
     */
    public function findCited(int $offset, int $limit): array;

    /**
     * Counts the books that findCited() finds over all the pages.
     */
    public function countCited(): int;
}
