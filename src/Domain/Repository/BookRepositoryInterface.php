<?php

declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Entity\Book;
use App\Domain\Enum\BookTagEnum;
use App\Domain\Enum\BookTypeEnum;

interface BookRepositoryInterface
{
    /**
     * Returns the books that are not deleted and that an episode that is not deleted cites.
     * The book that an episode cited last comes first, then the order is by title.
     * A null type and an empty list of tags do not filter.
     *
     * @param list<BookTagEnum> $tags a book must have all these tags
     *
     * @return list<Book>
     */
    public function findCited(int $offset, int $limit, ?BookTypeEnum $type = null, array $tags = []): array;

    /**
     * Counts the books that findCited() finds over all the pages.
     *
     * @param list<BookTagEnum> $tags
     */
    public function countCited(?BookTypeEnum $type = null, array $tags = []): int;

    /**
     * Returns the types of the books that findCited() finds with these tags, in the order of the enum.
     *
     * @param list<BookTagEnum> $tags
     *
     * @return list<BookTypeEnum>
     */
    public function findCitedTypes(array $tags): array;

    /**
     * Returns the tags of the books that findCited() finds with this type and these tags, in the order of the enum.
     *
     * @param list<BookTagEnum> $tags
     *
     * @return list<BookTagEnum>
     */
    public function findCitedTags(?BookTypeEnum $type, array $tags): array;
}
