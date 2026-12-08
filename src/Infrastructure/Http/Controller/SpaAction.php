<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Controller;

use App\Domain\Entity\Episode;
use App\Domain\Repository\EpisodeRepositoryInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Twig\Environment;

/**
 * Returns the page that loads the Vue application for every URL that no other route handles.
 * Vue Router then displays the page that matches the URL. The status is 404 when Vue Router
 * shows its "not found" page, so that the crawlers don't index it. assets/router/index.ts
 * lists the same routes.
 */
#[Route(
    '/{path}',
    name: 'spa',
    requirements: ['path' => '(?!(api|build)(/|$)|_).*'],
    defaults: ['path' => ''],
    methods: ['GET'],
    priority: -100,
)]
final readonly class SpaAction
{
    public function __construct(
        private Environment $twig,
        private EpisodeRepositoryInterface $episodeRepository,
    ) {
    }

    private function pageExists(string $path): bool
    {
        if (\in_array($path, ['', 'livres'], true)) {
            return true;
        }

        if (1 === preg_match('#^episodes/([^/]+)$#', $path, $matches)) {
            return $this->episodeRepository->findOneBySlug($matches[1]) instanceof Episode;
        }

        return false;
    }

    public function __invoke(string $path): Response
    {
        $status = $this->pageExists($path) ? Response::HTTP_OK : Response::HTTP_NOT_FOUND;

        return new Response($this->twig->render('spa.html.twig'), $status);
    }
}
