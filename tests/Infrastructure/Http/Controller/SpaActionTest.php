<?php

declare(strict_types=1);

namespace App\Tests\Infrastructure\Http\Controller;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Routing\Exception\ResourceNotFoundException;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Routing\RouterInterface;

final class SpaActionTest extends WebTestCase
{
    public function testItReturnsThePageThatLoadsTheVueApplication(): void
    {
        $client = self::createClient();

        $client->request('GET', '/episodes');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('#app');
        self::assertSelectorExists('script[src="/build/assets/app.js"]');
    }

    #[DataProvider('spaPaths')]
    public function testTheSpaRouteMatchesTheFrontEndPaths(string $path): void
    {
        self::assertSame('spa', $this->matchRoute($path));
    }

    /**
     * @return iterable<array{string}>
     */
    public static function spaPaths(): iterable
    {
        yield ['/'];
        yield ['/episodes'];
        yield ['/episodes/le-premier-episode'];
        yield ['/admin'];
        yield ['/apiculture'];
    }

    #[DataProvider('backEndPaths')]
    public function testTheSpaRouteDoesNotMatchTheBackEndPaths(string $path, ?string $expectedRoute): void
    {
        self::assertSame($expectedRoute, $this->matchRoute($path));
    }

    /**
     * @return iterable<array{string, ?string}>
     */
    public static function backEndPaths(): iterable
    {
        yield ['/api/episodes', 'api_episode_list'];
        yield ['/api/unknown', null];
        yield ['/build/assets/main.ts', null];
        yield ['/_profiler', null];
    }

    private function matchRoute(string $path): ?string
    {
        self::bootKernel();
        $router = self::getContainer()->get(RouterInterface::class);

        try {
            $route = $router->match($path)['_route'] ?? null;
        } catch (ResourceNotFoundException) {
            return null;
        }

        return is_string($route) ? $route : null;
    }
}
