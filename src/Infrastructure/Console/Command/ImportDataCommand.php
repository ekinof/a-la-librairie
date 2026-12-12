<?php

declare(strict_types=1);

namespace App\Infrastructure\Console\Command;

use App\Infrastructure\Import\Data\BookData;
use App\Infrastructure\Import\Data\EpisodeData;
use App\Infrastructure\Import\Data\SpeakerData;
use App\Infrastructure\Import\DataImporter;
use PHPMD\Attribute\SuppressWarnings;
use PHPMD\Rule\CleanCode\BooleanArgumentFlag;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:data:import',
    description: 'Make the database match the data of src/Infrastructure/Import/Data/',
)]
final readonly class ImportDataCommand
{
    public function __construct(
        private DataImporter $importer,
    ) {
    }

    // The console maps a flag option to a boolean argument.
    #[SuppressWarnings(BooleanArgumentFlag::class)]
    public function __invoke(
        SymfonyStyle $style,
        #[Option(description: 'Show what would change, without writing to the database')]
        bool $dryRun = false,
    ): int {
        $data = [SpeakerData::ROWS, BookData::ROWS, EpisodeData::ROWS];
        $report = $dryRun ? $this->importer->preview(...$data) : $this->importer->import(...$data);

        $style->table(
            ['', 'Created', 'Updated'],
            array_map(
                static fn (string $type, array $count): array => [$type, $count['created'], $count['updated']],
                array_keys($report->counts),
                $report->counts,
            ),
        );

        if ([] !== $report->deleted) {
            $style->warning([
                'These rows are deleted in the database, so the import does not change them:',
                ...$report->deleted,
            ]);
        }

        if (!$report->hasChanges()) {
            $style->success('The database already matches the data.');

            return Command::SUCCESS;
        }

        if ($dryRun) {
            $style->note('Dry run: nothing was written.');

            return Command::SUCCESS;
        }

        $style->success('The database now matches the data.');

        return Command::SUCCESS;
    }
}
