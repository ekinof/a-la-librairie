<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Contract\IdentifiableInterface;
use App\Domain\Contract\TimestampableInterface;
use App\Domain\Trait\TimestampTrait;
use App\Domain\Trait\UuidTrait;
use DateTimeImmutable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

// The parentheses around the WHERE clauses match what PostgreSQL returns, so that the schema
// diff stays empty: https://github.com/doctrine/dbal/issues/3780
#[ORM\Entity]
#[ORM\Table(name: 'episodes')]
#[ORM\UniqueConstraint(name: 'uniq_episodes_slug', columns: ['slug'], options: ['where' => '(deleted_at IS NULL)'])]
#[ORM\UniqueConstraint(
    name: 'uniq_episodes_short_title',
    columns: ['short_title'],
    options: ['where' => '(deleted_at IS NULL)'],
)]
class Episode implements IdentifiableInterface, TimestampableInterface
{
    use UuidTrait;
    use TimestampTrait;

    /**
     * @var Collection<int, Speaker>
     */
    #[ORM\ManyToMany(targetEntity: Speaker::class)]
    #[ORM\JoinTable(name: 'episode_speakers')]
    private Collection $speakers;

    /**
     * @var Collection<int, Book>
     */
    #[ORM\ManyToMany(targetEntity: Book::class)]
    #[ORM\JoinTable(name: 'episode_books')]
    private Collection $books;

    public function __construct(
        #[ORM\Column]
        private string $title,
        #[ORM\Column]
        private string $shortTitle,
        #[ORM\Column]
        private string $slug,
        #[ORM\Column]
        private string $youtubeUrl,
        #[ORM\Column(type: 'date_immutable')]
        private DateTimeImmutable $date,
        #[ORM\Column(nullable: true)]
        private ?string $location = null,
        ?Uuid $id = null,
    ) {
        $this->id = $id ?? Uuid::v7();
        $this->speakers = new ArrayCollection();
        $this->books = new ArrayCollection();
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getShortTitle(): string
    {
        return $this->shortTitle;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function getYoutubeUrl(): string
    {
        return $this->youtubeUrl;
    }

    public function getDate(): DateTimeImmutable
    {
        return $this->date;
    }

    public function getLocation(): ?string
    {
        return $this->location;
    }

    public function update(
        string $title,
        string $shortTitle,
        string $slug,
        string $youtubeUrl,
        DateTimeImmutable $date,
        ?string $location,
    ): void {
        $this->title = $title;
        $this->shortTitle = $shortTitle;
        $this->slug = $slug;
        $this->youtubeUrl = $youtubeUrl;
        $this->location = $location;

        // Doctrine compares objects by identity: a new instance of the same date would trigger an UPDATE.
        if ($date->format('Y-m-d') !== $this->date->format('Y-m-d')) {
            $this->date = $date;
        }
    }

    /**
     * @return Collection<int, Speaker>
     */
    public function getSpeakers(): Collection
    {
        return $this->speakers;
    }

    public function addSpeaker(Speaker $speaker): void
    {
        if (!$this->speakers->contains($speaker)) {
            $this->speakers->add($speaker);
        }
    }

    public function removeSpeaker(Speaker $speaker): void
    {
        $this->speakers->removeElement($speaker);
    }

    /**
     * @return Collection<int, Book>
     */
    public function getBooks(): Collection
    {
        return $this->books;
    }

    public function addBook(Book $book): void
    {
        if (!$this->books->contains($book)) {
            $this->books->add($book);
        }
    }

    public function removeBook(Book $book): void
    {
        $this->books->removeElement($book);
    }

    /**
     * The timeline shows each book of the episode as a git commit. The hash depends only on the
     * two titles, so that it does not change when the fixtures are loaded again with new ids.
     */
    public function getCommitHash(Book $book): string
    {
        return substr(sha1($this->title . "\n" . $book->getTitle()), 0, 7);
    }
}
