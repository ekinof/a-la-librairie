<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Controller\Book;

use App\Application\DTO\SearchBooksPayloadDTO;
use App\Application\Handler\SearchBooksHandler;
use App\Infrastructure\Http\Attribute\ApiRateLimit;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

/**
 * A request without body returns the first page, without filter.
 */
#[Route('/api/books/search', name: 'api_book_search', methods: ['POST'])]
#[ApiRateLimit]
final readonly class SearchBooksAction
{
    public function __construct(
        private SearchBooksHandler $handler,
    ) {
    }

    public function __invoke(
        #[MapRequestPayload]
        SearchBooksPayloadDTO $payload = new SearchBooksPayloadDTO(),
    ): JsonResponse {
        return new JsonResponse(($this->handler)($payload->toQuery()));
    }
}
