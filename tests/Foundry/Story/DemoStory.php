<?php

declare(strict_types=1);

namespace App\Tests\Foundry\Story;

use App\Domain\Enum\BookTagEnum;
use App\Domain\Enum\BookTypeEnum;
use App\Domain\Enum\SpeakerRoleEnum;
use App\Tests\Foundry\Factory\BookFactory;
use App\Tests\Foundry\Factory\EpisodeFactory;
use App\Tests\Foundry\Factory\SpeakerFactory;
use App\Tests\Foundry\Factory\UserFactory;
use DateTimeImmutable;
use Zenstruck\Foundry\Attribute\AsFixture;
use Zenstruck\Foundry\Story;

/**
 * Loads with: bin/console foundry:load-fixtures demo
 * The admin logs in with admin@example.com / admin.
 *
 * The data comes from the first five episodes of "À la French". The guests and the books
 * come from the transcripts in docs/transcripts/.
 */
#[AsFixture(name: 'demo')]
final class DemoStory extends Story
{
    public function build(): void
    {
        UserFactory::createOne(['email' => 'admin@example.com', 'password' => 'admin']);

        $owners = SpeakerFactory::new()->sequence([
            ['firstName' => 'Jean-Baptiste', 'lastName' => 'Kempf', 'role' => SpeakerRoleEnum::OWNER, 'handle' => '@jbkempf'],
            ['firstName' => 'Mehdi', 'lastName' => 'Medjaoui', 'role' => SpeakerRoleEnum::OWNER, 'handle' => '@medjawii'],
            ['firstName' => 'Steeve', 'lastName' => 'Morin', 'role' => SpeakerRoleEnum::OWNER, 'handle' => '@steeve'],
        ])->create();

        $neilZeghidour = SpeakerFactory::createOne([
            'firstName' => 'Neil',
            'lastName' => 'Zeghidour',
            'role' => SpeakerRoleEnum::GUEST,
            'handle' => null,
        ]);

        $ageOfAccess = BookFactory::createOne([
            'title' => "L'Âge de l'accès",
            'author' => 'Jeremy Rifkin',
            'isbn' => null,
            'type' => BookTypeEnum::BUSINESS,
            'tags' => [BookTagEnum::DIGITAL_ECONOMY],
        ]);
        $lesFurtifs = BookFactory::createOne([
            'title' => 'Les Furtifs',
            'author' => 'Alain Damasio',
            'isbn' => null,
            'type' => BookTypeEnum::SCIENCE_FICTION,
            'tags' => [BookTagEnum::DYSTOPIA],
        ]);
        $continuousApiManagement = BookFactory::new()->with([
            'author' => 'Mehdi Medjaoui, Erik Wilde, Ronnie Mitra, Mike Amundsen',
            'type' => BookTypeEnum::MANUAL,
            'tags' => [BookTagEnum::API, BookTagEnum::SOFTWARE_ARCHITECTURE],
        ])->sequence([
            ['title' => 'Continuous API Management', 'isbn' => '9781492043553'],
            ['title' => 'Continuous API Management, 2nd Edition', 'isbn' => '9781098103521'],
        ])->create();

        $episodes = [
            [
                'title' => 'Pourquoi Google is so back? OpenAI en Code Rouge🚨?',
                'slug' => 'pourquoi-google-is-so-back-openai-en-code-rouge',
                'youtubeUrl' => 'https://www.youtube.com/watch?v=IoWJFSSDrik',
                'date' => '2025-12-10',
            ],
            [
                'title' => 'Cloud, Avions, Hôpitaux, Voitures, IA...on vous dit tout! Le monde en PLS à cause du Code 🪲?',
                'slug' => 'le-monde-en-pls-a-cause-du-code',
                'youtubeUrl' => 'https://www.youtube.com/watch?v=J9CWp5AQz5E',
                'date' => '2025-12-19',
                'books' => [$ageOfAccess],
            ],
            [
                'title' => '💎 9 projets Open Source à ne surtout pas manquer !',
                'slug' => '9-projets-open-source-a-ne-surtout-pas-manquer',
                'youtubeUrl' => 'https://www.youtube.com/watch?v=e4JtdKbZJTg',
                'date' => '2026-01-06',
                'books' => $continuousApiManagement,
            ],
            [
                'title' => "On a testé le futur de l'IA Vocale avec Neil Zeghidour",
                'slug' => 'on-a-teste-le-futur-de-l-ia-vocale-avec-neil-zeghidour',
                'youtubeUrl' => 'https://www.youtube.com/watch?v=E5c6gpNI2rY',
                'date' => '2026-01-13',
                'guests' => [$neilZeghidour],
                'books' => [$lesFurtifs],
            ],
            [
                'title' => 'Nos 7 Prédictions pour 2026 : IA, Energie, Hardware, Financement, Talents!',
                'slug' => 'nos-7-predictions-pour-2026',
                'youtubeUrl' => 'https://www.youtube.com/watch?v=cM7CGDEx0E0',
                'date' => '2026-01-20',
            ],
        ];

        foreach ($episodes as $index => $episode) {
            EpisodeFactory::createOne([
                'title' => $episode['title'],
                'shortTitle' => sprintf('S01E%02d', $index + 1),
                'slug' => $episode['slug'],
                'youtubeUrl' => $episode['youtubeUrl'],
                'date' => new DateTimeImmutable($episode['date']),
                'location' => 'Néon Noir',
                'speakers' => [...$owners, ...$episode['guests'] ?? []],
                'books' => $episode['books'] ?? [],
            ]);
        }
    }
}
