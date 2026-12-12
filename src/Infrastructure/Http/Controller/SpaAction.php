<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Controller;

use App\Domain\Entity\Episode;
use App\Domain\Repository\EpisodeRepositoryInterface;
use LogicException;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\ServiceUnavailableHttpException;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Returns the page that loads the Vue application for every URL that no other route handles.
 * Vue Router then displays the page that matches the URL. The status is 404 when Vue Router
 * shows its "not found" page, so that the crawlers don't index it. assets/router/index.ts
 * lists the same routes. The page comes from Vite's production build, or from index.html
 * with Vite dev-server URLs in dev and test.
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
    private const string ENTRY = '/assets/main.ts';

    public function __construct(
        #[Autowire('%kernel.project_dir%')]
        private string $projectDir,
        #[Autowire('%kernel.environment%')]
        private string $environment,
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

    private function html(): string
    {
        if ('prod' !== $this->environment) {
            $html = $this->read('/index.html', 'The front end entry point is not available.');

            $entry = '<script type="module" src="' . self::ENTRY . '"></script>';
            if (!str_contains($html, $entry)) {
                throw new LogicException('The Vite entry script is missing from index.html.');
            }

            return str_replace(
                $entry,
                '<script type="module" src="/build/@vite/client"></script>'
                . '<script type="module" src="/build' . self::ENTRY . '"></script>',
                $html,
            );
        }

        return $this->read('/public/build/index.html', 'The front end is not built: run "corepack yarn build".');
    }

    private function read(string $file, string $message): string
    {
        $path = $this->projectDir . $file;
        $html = is_file($path) ? file_get_contents($path) : false;
        if (false === $html) {
            throw new ServiceUnavailableHttpException(null, $message);
        }

        return $html;
    }

    public function __invoke(string $path): Response
    {
        $status = $this->pageExists($path) ? Response::HTTP_OK : Response::HTTP_NOT_FOUND;

        return new Response($this->html(), $status, ['Content-Type' => 'text/html; charset=UTF-8']);
    }
}
