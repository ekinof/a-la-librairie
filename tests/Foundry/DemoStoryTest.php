<?php

declare(strict_types=1);

namespace App\Tests\Foundry;

use App\Domain\Entity\Episode;
use App\Domain\Entity\Podcast;
use App\Domain\Entity\Speaker;
use App\Domain\Entity\User;
use App\Domain\Enum\SpeakerRoleEnum;
use App\Tests\Foundry\Story\DemoStory;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Zenstruck\Foundry\Test\Factories;

final class DemoStoryTest extends KernelTestCase
{
    use Factories;

    private EntityManagerInterface $entityManager;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->entityManager = self::getContainer()->get(EntityManagerInterface::class);
        $this->entityManager->getConnection()->beginTransaction();
    }

    protected function tearDown(): void
    {
        $this->entityManager->getConnection()->rollBack();
        parent::tearDown();
    }

    public function testItLoadsTheFirstFiveEpisodesOfALaFrench(): void
    {
        DemoStory::load();

        $podcast = $this->entityManager->getRepository(Podcast::class)->findOneBy(['name' => 'À la French']);
        self::assertInstanceOf(Podcast::class, $podcast);
        self::assertSame(3, $this->entityManager->getRepository(Speaker::class)->count(['role' => SpeakerRoleEnum::OWNER]));

        $episodes = $this->entityManager->getRepository(Episode::class)->findBy([], ['shortTitle' => 'ASC']);
        self::assertSame(['S01E01', 'S01E02', 'S01E03', 'S01E04', 'S01E05'], array_map(
            static fn (Episode $episode): string => $episode->getShortTitle(),
            $episodes,
        ));
        foreach ($episodes as $episode) {
            self::assertSame('Néon Noir', $episode->getLocation());
        }

        self::assertSame('https://www.youtube.com/watch?v=IoWJFSSDrik', $episodes[0]->getYoutubeUrl());
        self::assertCount(3, $episodes[0]->getSpeakers());
        self::assertCount(0, $episodes[0]->getBooks());

        self::assertSame("L'Âge de l'accès", $episodes[1]->getBooks()->first()?->getTitle());

        self::assertCount(2, $episodes[2]->getBooks());

        self::assertCount(4, $episodes[3]->getSpeakers());
        self::assertSame('Les Furtifs', $episodes[3]->getBooks()->first()?->getTitle());

        self::assertInstanceOf(User::class, $this->entityManager->getRepository(User::class)->findOneBy(['email' => 'admin@example.com']));
    }
}
