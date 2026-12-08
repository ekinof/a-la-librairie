<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Controller\Episode;

use App\Application\DTO\SearchEpisodesPayloadDTO;
use App\Application\Handler\SearchEpisodesHandler;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

/**
 * A request without body returns the first page, without filter.
 */
#[Route('/api/episodes/search', name: 'api_episode_search', methods: ['POST'])]
final readonly class SearchEpisodesAction
{
    public function __construct(
        private SearchEpisodesHandler $handler,
    ) {
    }

    public function __invoke(
        #[MapRequestPayload]
        SearchEpisodesPayloadDTO $payload = new SearchEpisodesPayloadDTO(),
    ): JsonResponse {
        return new JsonResponse(($this->handler)($payload->toQuery()));
    }
}
