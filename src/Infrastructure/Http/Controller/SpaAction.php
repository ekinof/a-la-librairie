<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Twig\Environment;

/**
 * Returns the page that loads the Vue application for every URL that no other route handles.
 * Vue Router then displays the page that matches the URL.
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
    ) {
    }

    public function __invoke(): Response
    {
        return new Response($this->twig->render('spa.html.twig'));
    }
}
