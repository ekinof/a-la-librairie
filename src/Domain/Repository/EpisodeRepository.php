<?php

declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Entity\Episode;

interface EpisodeRepository
{
    /**
     * Returns the episodes that are not deleted, the most recent first.
     *
     * @return list<Episode>
     */
    public function findLatest(): array;
}
