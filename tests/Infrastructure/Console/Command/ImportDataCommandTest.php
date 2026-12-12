<?php

declare(strict_types=1);

namespace App\Tests\Infrastructure\Console\Command;

use App\Domain\Entity\Episode;
use DateTimeImmutable;
use App\Infrastructure\Import\Data\EpisodeData;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Console\Tester\CommandTester;

final class ImportDataCommandTest extends KernelTestCase
{
    private EntityManagerInterface $entityManager;
    private CommandTester $tester;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->entityManager = self::getContainer()->get(EntityManagerInterface::class);
        $this->entityManager->getConnection()->beginTransaction();
        $this->tester = new CommandTester(new Application(self::$kernel)->find('app:data:import'));
    }

    protected function tearDown(): void
    {
        $this->entityManager->getConnection()->rollBack();
        parent::tearDown();
    }

    public function testItImportsTheDataOnce(): void
    {
        $this->tester->execute([]);

        $this->tester->assertCommandIsSuccessful();
        self::assertStringContainsString('The database now matches the data.', $this->tester->getDisplay());
        self::assertSame(\count(EpisodeData::ROWS), $this->entityManager->getRepository(Episode::class)->count([]));

        $this->entityManager->clear();
        $this->tester->execute([]);

        $this->tester->assertCommandIsSuccessful();
        self::assertStringContainsString('The database already matches the data.', $this->tester->getDisplay());
    }

    public function testADryRunWritesNothing(): void
    {
        $this->tester->execute(['--dry-run' => true]);

        $this->tester->assertCommandIsSuccessful();
        self::assertStringContainsString('Dry run: nothing was written.', $this->tester->getDisplay());
        self::assertSame(0, $this->entityManager->getRepository(Episode::class)->count([]));
    }

    public function testItListsTheDeletedRows(): void
    {
        $this->tester->execute([]);
        $episode = $this->entityManager->find(Episode::class, EpisodeData::ROWS[0]['id']);
        self::assertInstanceOf(Episode::class, $episode);
        $episode->delete(new DateTimeImmutable());
        $this->entityManager->flush();
        $this->entityManager->clear();

        $this->tester->execute([]);

        $this->tester->assertCommandIsSuccessful();
        self::assertStringContainsString('episodes ' . EpisodeData::ROWS[0]['id'], $this->tester->getDisplay());
    }
}
