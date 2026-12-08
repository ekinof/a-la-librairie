<?php

declare(strict_types=1);

namespace App\Tests\Infrastructure\Http;

use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ApiRateLimitTest extends WebTestCase
{
    private const int LIMIT = 60;

    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = self::createClient();
        // In the test environment, the state of the rate limiter lives as long as the kernel.
        $this->client->disableReboot();
    }

    public function testTheApiAcceptsTheRequestsUpToTheLimit(): void
    {
        $this->client->request('POST', '/api/episodes/search');

        self::assertResponseIsSuccessful();
        self::assertResponseHeaderSame('X-RateLimit-Limit', (string) self::LIMIT);
        self::assertResponseHeaderSame('X-RateLimit-Remaining', (string) (self::LIMIT - 1));
    }

    public function testTheApiRejectsTheRequestsOverTheLimitWithA429(): void
    {
        $this->sendRequests(self::LIMIT, '/api/episodes/search');

        $this->client->request('POST', '/api/episodes/search');

        self::assertResponseStatusCodeSame(429);
        self::assertResponseHasHeader('Retry-After');
    }

    public function testAllTheApiRoutesShareTheLimitOfAClient(): void
    {
        $this->sendRequests(self::LIMIT / 2, '/api/episodes/search');
        $this->sendRequests(self::LIMIT / 2, '/api/books/search');

        $this->client->request('GET', '/api/episodes/an-episode-that-does-not-exist');

        self::assertResponseStatusCodeSame(429);
    }

    public function testAnInvalidPayloadCountsInTheLimit(): void
    {
        for ($i = 0; $i < self::LIMIT; ++$i) {
            $this->client->jsonRequest('POST', '/api/episodes/search', ['limit' => 1000]);
        }

        $this->client->request('POST', '/api/episodes/search');

        self::assertResponseStatusCodeSame(429);
    }

    public function testEachClientIpHasItsOwnLimit(): void
    {
        $this->sendRequests(self::LIMIT, '/api/episodes/search');

        $this->client->request('POST', '/api/episodes/search', server: ['REMOTE_ADDR' => '203.0.113.7']);

        self::assertResponseIsSuccessful();
    }

    public function testTheIpv6AddressesOfTheSame64NetworkShareTheLimit(): void
    {
        for ($i = 0; $i < self::LIMIT; ++$i) {
            $this->client->request('POST', '/api/episodes/search', server: ['REMOTE_ADDR' => '2001:db8:1:2::' . dechex($i + 1)]);
        }

        $this->client->request('POST', '/api/episodes/search', server: ['REMOTE_ADDR' => '2001:db8:1:2:ffff::1']);

        self::assertResponseStatusCodeSame(429);
    }

    private function sendRequests(int $count, string $uri): void
    {
        for ($i = 0; $i < $count; ++$i) {
            $this->client->request('POST', $uri);
        }
    }
}
