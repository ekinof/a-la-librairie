<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\Episode;
use App\Domain\Repository\EpisodeRepository;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineEpisodeRepository implements EpisodeRepository
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function findLatest(): array
    {
        /** @var list<Episode> */
        return $this->entityManager->createQueryBuilder()
            ->select('episode', 'podcast')
            ->from(Episode::class, 'episode')
            ->join('episode.podcast', 'podcast')
            ->where('episode.deletedAt IS NULL')
            ->orderBy('episode.date', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
