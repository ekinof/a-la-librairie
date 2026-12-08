<?php

declare(strict_types=1);

namespace App\Tests\Domain\Entity;

use App\Domain\Entity\Podcast;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\UuidV7;

final class PodcastTest extends TestCase
{
    public function testItHasAUuidV7(): void
    {
        $podcast = new Podcast('À la librairie', 'https://www.youtube.com/@alalibrairie');

        self::assertInstanceOf(UuidV7::class, $podcast->getId());
    }

    public function testItKeepsItsNameAndYoutubeUrl(): void
    {
        $podcast = new Podcast('À la librairie', 'https://www.youtube.com/@alalibrairie');

        self::assertSame('À la librairie', $podcast->getName());
        self::assertSame('https://www.youtube.com/@alalibrairie', $podcast->getYoutubeUrl());
    }
}
