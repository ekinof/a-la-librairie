<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Controller\Book;

use App\Application\DTO\BookFiltersPayloadDTO;
use App\Application\Handler\GetBookFiltersHandler;
use App\Infrastructure\Http\Attribute\ApiRateLimit;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

/**
 * A request without body returns the types and the tags of all the cited books.
 */
#[Route('/api/books/filters', name: 'api_book_filters', methods: ['POST'])]
#[ApiRateLimit]
final readonly class GetBookFiltersAction
{
    public function __construct(
        private GetBookFiltersHandler $handler,
    ) {
    }

    public function __invoke(
        #[MapRequestPayload]
        BookFiltersPayloadDTO $payload = new BookFiltersPayloadDTO(),
    ): JsonResponse {
        return new JsonResponse(($this->handler)($payload->toQuery()));
    }
}
