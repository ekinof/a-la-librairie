<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\Book;
use App\Domain\Entity\Episode;
use App\Domain\Enum\BookTagEnum;
use App\Domain\Enum\BookTypeEnum;
use App\Domain\Repository\BookRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\QueryBuilder;

final readonly class DoctrineBookRepository implements BookRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function findCited(int $offset, int $limit, ?BookTypeEnum $type = null, array $tags = []): array
    {
        /** @var list<Book> */
        return $this->createCitedQueryBuilder($type, $tags)
            ->addSelect('MAX(episode.date) AS HIDDEN lastCitedOn')
            ->groupBy('book')
            ->orderBy('lastCitedOn', 'DESC')
            ->addOrderBy('book.title')
            ->addOrderBy('book.id')
            ->setFirstResult($offset)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    public function countCited(?BookTypeEnum $type = null, array $tags = []): int
    {
        return (int) $this->createCitedQueryBuilder($type, $tags)
            ->select('COUNT(DISTINCT book.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    // A scalar result keeps the database values: the enumType and the JSON type of the mapping don't apply.
    public function findCitedTypes(array $tags): array
    {
        /** @var list<string> $values */
        $values = $this->createCitedQueryBuilder(null, $tags)
            ->select('DISTINCT book.type')
            ->andWhere('book.type IS NOT NULL')
            ->getQuery()
            ->getSingleColumnResult();

        return array_values(array_filter(
            BookTypeEnum::cases(),
            static fn (BookTypeEnum $type): bool => \in_array($type->value, $values, true),
        ));
    }

    public function findCitedTags(?BookTypeEnum $type, array $tags): array
    {
        /** @var list<string> $lists */
        $lists = $this->createCitedQueryBuilder($type, $tags)
            ->select('DISTINCT book.tags')
            ->getQuery()
            ->getSingleColumnResult();
        $values = array_merge([], ...array_map(
            static fn (string $list): array => (array) json_decode($list, true, flags: \JSON_THROW_ON_ERROR),
            $lists,
        ));

        return array_values(array_filter(
            BookTagEnum::cases(),
            static fn (BookTagEnum $tag): bool => \in_array($tag->value, $values, true),
        ));
    }

    /**
     * @param list<BookTagEnum> $tags
     */
    private function createCitedQueryBuilder(?BookTypeEnum $type, array $tags): QueryBuilder
    {
        // Episode::$books has no inverse side on Book, so the join goes through MEMBER OF.
        $queryBuilder = $this->entityManager->createQueryBuilder()
            ->select('book')
            ->from(Book::class, 'book')
            ->join(Episode::class, 'episode', 'WITH', 'book MEMBER OF episode.books')
            ->where('book.deletedAt IS NULL')
            ->andWhere('episode.deletedAt IS NULL');

        if ($type instanceof BookTypeEnum) {
            $queryBuilder->andWhere('book.type = :type')->setParameter('type', $type);
        }
        if ([] !== $tags) {
            $values = array_map(static fn (BookTagEnum $tag): string => $tag->value, $tags);
            $queryBuilder
                ->andWhere('JSONB_CONTAINS(book.tags, :tags) = true')
                ->setParameter('tags', json_encode($values, \JSON_THROW_ON_ERROR));
        }

        return $queryBuilder;
    }
}
