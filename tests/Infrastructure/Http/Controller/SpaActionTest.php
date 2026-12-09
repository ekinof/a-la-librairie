<?php

declare(strict_types=1);

namespace App\Tests\Infrastructure\Http\Controller;

use App\Tests\Foundry\Factory\EpisodeFactory;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Routing\Exception\ResourceNotFoundException;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Routing\RouterInterface;
use Zenstruck\Foundry\Test\Factories;

final class SpaActionTest extends WebTestCase
{
    use Factories;

    public function testItReturnsThePageThatLoadsTheVueApplication(): void
    {
        $client = self::createClient();

        $client->request('GET', '/');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('#app');
        self::assertSelectorExists('script[src="/build/assets/main.ts"]');
    }

    public function testThePageOfTheBooksExists(): void
    {
        $client = self::createClient();

        $client->request('GET', '/livres');

        self::assertResponseIsSuccessful();
    }

    public function testThePageOfAnEpisodeExistsWhenTheEpisodeExists(): void
    {
        $client = self::createClient();
        $entityManager = self::getContainer()->get(EntityManagerInterface::class);
        $entityManager->getConnection()->beginTransaction();
        $client->disableReboot();
        EpisodeFactory::createOne(['slug' => 'le-premier-episode']);

        $client->request('GET', '/episodes/le-premier-episode');

        self::assertResponseIsSuccessful();
        $entityManager->getConnection()->rollBack();
    }

    public function testThePageOfADeletedEpisodeIsNotFound(): void
    {
        $client = self::createClient();
        $entityManager = self::getContainer()->get(EntityManagerInterface::class);
        $entityManager->getConnection()->beginTransaction();
        $client->disableReboot();
        $episode = EpisodeFactory::createOne(['slug' => 'un-episode-supprime']);
        $episode->delete(new DateTimeImmutable());
        $entityManager->flush();

        $client->request('GET', '/episodes/un-episode-supprime');

        self::assertResponseStatusCodeSame(404);
        $entityManager->getConnection()->rollBack();
    }

    /**
     * Vue Router shows its "not found" page, and the status tells it to the crawlers.
     */
    #[DataProvider('unknownPaths')]
    public function testAnUnknownPageReturnsTheVueApplicationWithA404(string $path): void
    {
        $client = self::createClient();

        $client->request('GET', $path);

        self::assertResponseStatusCodeSame(404);
        self::assertSelectorExists('#app');
    }

    /**
     * @return iterable<array{string}>
     */
    public static function unknownPaths(): iterable
    {
        yield ['/episodes'];
        yield ['/episodes/un-episode-qui-n-existe-pas'];
        yield ['/episodes/a/b'];
        yield ['/admin'];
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
        yield ['/api/episodes', null];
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
