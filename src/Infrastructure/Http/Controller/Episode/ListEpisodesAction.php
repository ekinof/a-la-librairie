<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Controller\Episode;

use App\Application\Episode\ListEpisodes;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/episodes', name: 'api_episode_list', methods: ['GET'])]
final readonly class ListEpisodesAction
{
    public function __construct(
        private ListEpisodes $listEpisodes,
    ) {
    }

    public function __invoke(): JsonResponse
    {
        return new JsonResponse(($this->listEpisodes)());
    }
}
