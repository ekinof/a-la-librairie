<?php

declare(strict_types=1);

namespace App\Infrastructure\Import;

use App\Domain\Entity\Book;
use App\Domain\Entity\Episode;
use App\Domain\Entity\Speaker;
use App\Domain\Enum\BookTagEnum;
use App\Domain\Enum\BookTypeEnum;
use App\Domain\Enum\SpeakerRoleEnum;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use UnexpectedValueException;

/**
 * Makes the database match the data: it creates the missing entities and updates the others,
 * found by their id. An entity that is not in the data stays as it is. The speakers and the
 * books of an episode become the ones of the data. A deleted entity stays as it is, and the
 * report lists it.
 *
 * An episode refers to a speaker by "first name last name" and to a book by ISBN.
 *
 * @phpstan-type SpeakerRow array{
 *     id: string,
 *     firstName: string,
 *     lastName: string,
 *     role: SpeakerRoleEnum,
 *     handle: ?string,
 * }
 * @phpstan-type BookRow array{
 *     id: string,
 *     title: string,
 *     author: string,
 *     isbn: string,
 *     type: BookTypeEnum,
 *     tags: list<BookTagEnum>,
 * }
 * @phpstan-type EpisodeRow array{
 *     id: string,
 *     shortTitle: string,
 *     title: string,
 *     slug: string,
 *     youtubeUrl: string,
 *     date: string,
 *     location: ?string,
 *     speakers: list<string>,
 *     books: list<string>,
 * }
 */
final readonly class DataImporter
{
    private const array LABELS = [
        Speaker::class => 'speakers',
        Book::class => 'books',
        Episode::class => 'episodes',
    ];

    public function __construct(
        private EntityManagerInterface $entityManager,
        private ValidatorInterface $validator,
    ) {
    }

    /**
     * @param list<SpeakerRow> $speakers
     * @param list<BookRow>    $books
     * @param list<EpisodeRow> $episodes
     *
     * @throws UnexpectedValueException when an episode refers to a missing row, or a book is invalid
     */
    public function import(array $speakers, array $books, array $episodes): ImportReport
    {
        return $this->entityManager->wrapInTransaction(
            fn (): ImportReport => $this->prepare($speakers, $books, $episodes, write: true),
        );
    }

    /**
     * Tells what import() would change, without writing to the database.
     *
     * @param list<SpeakerRow> $speakers
     * @param list<BookRow>    $books
     * @param list<EpisodeRow> $episodes
     *
     * @throws UnexpectedValueException when an episode refers to a missing row, or a book is invalid
     */
    public function preview(array $speakers, array $books, array $episodes): ImportReport
    {
        $report = $this->prepare($speakers, $books, $episodes, write: false);
        $this->entityManager->clear();

        return $report;
    }

    /**
     * Doctrine runs the INSERTs before the UPDATEs in a flush. A new book or episode can take the
     * ISBN or the slug that an existing one gives up, so the updates are written first.
     *
     * @param list<SpeakerRow> $speakers
     * @param list<BookRow>    $books
     * @param list<EpisodeRow> $episodes
     */
    private function prepare(array $speakers, array $books, array $episodes, bool $write): ImportReport
    {
        $deleted = [];
        $speakersByName = $this->prepareSpeakers($speakers, $deleted);
        $existingBooks = $this->findExisting(Book::class, array_column($books, 'id'), $deleted);
        $existingEpisodes = $this->findExisting(Episode::class, array_column($episodes, 'id'), $deleted);

        $this->updateExisting($books, $existingBooks, $episodes, $existingEpisodes);
        $changes = $this->collectChanges([], $write);

        $this->createAndLink($speakersByName, $books, $existingBooks, $episodes, $existingEpisodes);
        $changes = $this->collectChanges($changes, $write);

        return $this->report($changes, $deleted);
    }

    /**
     * @param list<BookRow>          $books
     * @param array<string, Book>    $existingBooks
     * @param list<EpisodeRow>       $episodes
     * @param array<string, Episode> $existingEpisodes
     */
    private function updateExisting(array $books, array $existingBooks, array $episodes, array $existingEpisodes): void
    {
        foreach ($books as $row) {
            $book = $existingBooks[$this->normalize($row['id'])] ?? null;
            if (null !== $book && !$book->isDeleted()) {
                $book->update($row['title'], $row['author'], $row['isbn'], $row['type'], $row['tags']);
                $this->validate($book);
            }
        }
        foreach ($episodes as $row) {
            $episode = $existingEpisodes[$this->normalize($row['id'])] ?? null;
            if (null !== $episode && !$episode->isDeleted()) {
                $episode->update(
                    $row['title'],
                    $row['shortTitle'],
                    $row['slug'],
                    $row['youtubeUrl'],
                    new DateTimeImmutable($row['date']),
                    $row['location'],
                );
            }
        }
    }

    /**
     * @param array<string, Speaker> $speakersByName
     * @param list<BookRow>          $books
     * @param array<string, Book>    $existingBooks
     * @param list<EpisodeRow>       $episodes
     * @param array<string, Episode> $existingEpisodes
     */
    private function createAndLink(
        array $speakersByName,
        array $books,
        array $existingBooks,
        array $episodes,
        array $existingEpisodes,
    ): void {
        $booksByIsbn = [];
        foreach ($books as $row) {
            $booksByIsbn[$row['isbn']] = $existingBooks[$this->normalize($row['id'])] ?? $this->createBook($row);
        }
        foreach ($episodes as $row) {
            $episode = $existingEpisodes[$this->normalize($row['id'])] ?? $this->createEpisode($row);
            if ($episode->isDeleted()) {
                continue;
            }
            $this->syncSpeakers($episode, array_map(
                static fn (string $name): Speaker => self::get($speakersByName, $name, 'speaker', $row['slug']),
                $row['speakers'],
            ));
            $this->syncBooks($episode, array_map(
                static fn (string $isbn): Book => self::get($booksByIsbn, $isbn, 'book', $row['slug']),
                $row['books'],
            ));
        }
    }

    /**
     * @param list<SpeakerRow> $rows
     * @param list<string>     $deleted
     *
     * @return array<string, Speaker> the speakers by "first name last name"
     */
    private function prepareSpeakers(array $rows, array &$deleted): array
    {
        $existing = $this->findExisting(Speaker::class, array_column($rows, 'id'), $deleted);
        $speakers = [];
        foreach ($rows as $row) {
            $speaker = $existing[$this->normalize($row['id'])] ?? null;
            if (null !== $speaker && !$speaker->isDeleted()) {
                $speaker->update($row['firstName'], $row['lastName'], $row['role'], $row['handle']);
            }
            $speakers[$row['firstName'] . ' ' . $row['lastName']] = $speaker ?? $this->persist(new Speaker(
                $row['firstName'],
                $row['lastName'],
                $row['role'],
                $row['handle'],
                Uuid::fromString($row['id']),
            ));
        }

        return $speakers;
    }

    private function validate(Book $book): Book
    {
        $violations = $this->validator->validate($book);
        if (\count($violations) > 0) {
            throw new UnexpectedValueException(\sprintf('The book "%s" is invalid: %s', $book->getIsbn(), $violations));
        }

        return $book;
    }

    /**
     * @param BookRow $row
     */
    private function createBook(array $row): Book
    {
        return $this->validate($this->persist(new Book(
            $row['title'],
            $row['author'],
            $row['isbn'],
            $row['type'],
            $row['tags'],
            Uuid::fromString($row['id']),
        )));
    }

    /**
     * @param EpisodeRow $row
     */
    private function createEpisode(array $row): Episode
    {
        return $this->persist(new Episode(
            $row['title'],
            $row['shortTitle'],
            $row['slug'],
            $row['youtubeUrl'],
            new DateTimeImmutable($row['date']),
            $row['location'],
            Uuid::fromString($row['id']),
        ));
    }

    /**
     * @template T of Speaker|Book|Episode
     *
     * @param class-string<T> $class
     * @param list<string>    $ids
     * @param list<string>    $deleted the deleted entities, as "type id"
     *
     * @return array<string, T> the entities by id, the deleted ones included
     */
    private function findExisting(string $class, array $ids, array &$deleted): array
    {
        $entities = [];
        $ids = array_map($this->normalize(...), $ids);
        foreach ($this->entityManager->getRepository($class)->findBy(['id' => $ids]) as $entity) {
            $id = $entity->getId()->toRfc4122();
            $entities[$id] = $entity;
            if ($entity->isDeleted()) {
                $deleted[] = self::LABELS[$class] . ' ' . $id;
            }
        }

        return $entities;
    }

    /**
     * @template T of object
     *
     * @param T $entity
     *
     * @return T
     */
    private function persist(object $entity): object
    {
        $this->entityManager->persist($entity);

        return $entity;
    }

    /**
     * @param list<Speaker> $speakers
     */
    private function syncSpeakers(Episode $episode, array $speakers): void
    {
        foreach ($episode->getSpeakers()->toArray() as $speaker) {
            if (!\in_array($speaker, $speakers, true)) {
                $episode->removeSpeaker($speaker);
            }
        }
        foreach ($speakers as $speaker) {
            $episode->addSpeaker($speaker);
        }
    }

    /**
     * @param list<Book> $books
     */
    private function syncBooks(Episode $episode, array $books): void
    {
        foreach ($episode->getBooks()->toArray() as $book) {
            if (!\in_array($book, $books, true)) {
                $episode->removeBook($book);
            }
        }
        foreach ($books as $book) {
            $episode->addBook($book);
        }
    }

    /**
     * Adds the pending changes to the ones found so far, then writes them when $write is true.
     *
     * @param array<int, array{object, 'created'|'updated'}> $changes the changes found so far, by object id
     *
     * @return array<int, array{object, 'created'|'updated'}>
     */
    private function collectChanges(array $changes, bool $write): array
    {
        $unitOfWork = $this->entityManager->getUnitOfWork();
        $unitOfWork->computeChangeSets();

        foreach ($unitOfWork->getScheduledEntityInsertions() as $entity) {
            $changes[spl_object_id($entity)] = [$entity, 'created'];
        }
        foreach ($unitOfWork->getScheduledEntityUpdates() as $entity) {
            $changes[spl_object_id($entity)] ??= [$entity, 'updated'];
        }
        // A change of the speakers or the books of an episode is an update of the episode.
        foreach ($unitOfWork->getScheduledCollectionUpdates() as $collection) {
            $owner = $collection->getOwner();
            if (null !== $owner) {
                $changes[spl_object_id($owner)] ??= [$owner, 'updated'];
            }
        }

        if ($write) {
            $this->entityManager->flush();
        }

        return $changes;
    }

    /**
     * @param array<int, array{object, 'created'|'updated'}> $changes
     * @param list<string>                                   $deleted
     */
    private function report(array $changes, array $deleted): ImportReport
    {
        $counts = array_fill_keys(self::LABELS, ['created' => 0, 'updated' => 0]);
        foreach ($changes as [$entity, $change]) {
            // The unit of work can hold other entities, and proxies of these ones.
            $label = self::LABELS[$this->entityManager->getClassMetadata($entity::class)->getName()] ?? null;
            if (null !== $label) {
                ++$counts[$label][$change];
            }
        }

        return new ImportReport($counts, $deleted);
    }

    private function normalize(string $id): string
    {
        return Uuid::fromString($id)->toRfc4122();
    }

    /**
     * @template T of object
     *
     * @param array<string, T> $entities
     *
     * @return T
     */
    private static function get(array $entities, string $key, string $type, string $slug): object
    {
        return $entities[$key] ?? throw new UnexpectedValueException(\sprintf(
            'The episode "%s" refers to the %s "%s", which is not in the data.',
            $slug,
            $type,
            $key,
        ));
    }
}
