<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Controller\Episode;

use App\Application\DTO\EpisodeDetailsDTO;
use App\Application\Handler\GetOneEpisodeHandler;
use App\Application\Query\GetOneEpisodeQuery;
use App\Infrastructure\Http\Attribute\ApiRateLimit;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/episodes/{slug}', name: 'api_episode_get_one', methods: ['GET'])]
#[ApiRateLimit]
final readonly class GetOneEpisodeAction
{
    public function __construct(
        private GetOneEpisodeHandler $handler,
    ) {
    }

    public function __invoke(string $slug): JsonResponse
    {
        $episode = ($this->handler)(new GetOneEpisodeQuery($slug));
        if (!$episode instanceof EpisodeDetailsDTO) {
            throw new NotFoundHttpException(sprintf('No episode has the slug "%s".', $slug));
        }

        return new JsonResponse($episode);
    }
}
