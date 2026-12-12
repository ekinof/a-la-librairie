<?php

declare(strict_types=1);

namespace App\Infrastructure\Import\Data;

use App\Domain\Enum\BookTagEnum;
use App\Domain\Enum\BookTypeEnum;

/**
 * The books cited in the episodes. The comment above a book says where it is cited.
 * An episode refers to a book by its ISBN.
 */
final class BookData
{
    /**
     * @var list<array{id: string, title: string, author: string, isbn: string, type: BookTypeEnum, tags: list<BookTagEnum>}>
     */
    public const array ROWS = [
        // S01E02: Cité par Mehdi sur l'économie de l'abonnement (le transcript dit 2002, le livre date de 2000).
        ['id' => '01a26957-98a6-77a8-b1f1-69cc8c0def99', 'title' => "L'Âge de l'accès", 'author' => 'Jeremy Rifkin', 'isbn' => '9782707132901', 'type' => BookTypeEnum::BUSINESS, 'tags' => [BookTagEnum::DIGITAL_ECONOMY]],
        // S01E03: Les livres de Mehdi chez O'Reilly, indexés par Anthropic.
        // S01E12: Le livre de Mehdi, cité en plaisantant sur le design d'API.
        ['id' => '01a26957-98a8-74bc-9495-a3bee8472ded', 'title' => 'Continuous API Management', 'author' => 'Mehdi Medjaoui, Erik Wilde, Ronnie Mitra, Mike Amundsen', 'isbn' => '9781492043553', 'type' => BookTypeEnum::MANUAL, 'tags' => [BookTagEnum::API, BookTagEnum::SOFTWARE_ARCHITECTURE]],
        ['id' => '01a26957-98a8-750a-8d3a-63ba9232f245', 'title' => 'Continuous API Management, 2nd Edition', 'author' => 'Mehdi Medjaoui, Erik Wilde, Ronnie Mitra, Mike Amundsen', 'isbn' => '9781098103521', 'type' => BookTypeEnum::MANUAL, 'tags' => [BookTagEnum::API, BookTagEnum::SOFTWARE_ARCHITECTURE]],
        // S01E04: Alain Damasio et la place de la voix dans son roman.
        ['id' => '01a26957-98a9-7ea8-8bdf-cd8b1b0a0d63', 'title' => 'Les Furtifs', 'author' => 'Alain Damasio', 'isbn' => '9782072847929', 'type' => BookTypeEnum::SCIENCE_FICTION, 'tags' => [BookTagEnum::DYSTOPIA]],
        // S01E07: « Super livre » sur la disparition des couleurs.
        ['id' => '01a26957-98ab-7b87-9aca-fe1e407f45ec', 'title' => 'Chromophobia', 'author' => 'David Batchelor', 'isbn' => '9781861890740', 'type' => BookTypeEnum::ESSAY, 'tags' => [BookTagEnum::COLOR]],
        // S01E07: Chris Anderson et la loi de puissance du web (le transcript dit 2004, le livre date de 2006).
        ['id' => '01a26957-98ab-7be0-9e6b-637c3671dba1', 'title' => 'The Long Tail', 'author' => 'Chris Anderson', 'isbn' => '9781401309664', 'type' => BookTypeEnum::BUSINESS, 'tags' => [BookTagEnum::DIGITAL_ECONOMY, BookTagEnum::WEB]],
        // S01E09: Kahneman cité à propos du Hierarchical Reasoning Model.
        ['id' => '01a26957-98ad-747d-8f2c-0ba4c82076b0', 'title' => 'Système 1 / Système 2 : Les deux vitesses de la pensée', 'author' => 'Daniel Kahneman', 'isbn' => '9782080489975', 'type' => BookTypeEnum::SCIENCE, 'tags' => [BookTagEnum::COGNITIVE_PSYCHOLOGY]],
        // S01E11: La BD qui invente le chessboxing (le transcript dit 2003, la BD date de 1992).
        ['id' => '01a26957-98ae-7fb5-8701-58bd03d1c470', 'title' => 'Froid Équateur', 'author' => 'Enki Bilal', 'isbn' => '9782203353299', 'type' => BookTypeEnum::COMIC, 'tags' => [BookTagEnum::CHESS, BookTagEnum::DYSTOPIA]],
        ['id' => '01a26957-98ae-7ff9-b0a2-eca4c761520a', 'title' => "Une boussole sur l'échiquier", 'author' => 'Xavier Parmentier', 'isbn' => '9782916340029', 'type' => BookTypeEnum::MANUAL, 'tags' => [BookTagEnum::CHESS]],
        // S01E12: Sam Newman : une interface sert autant à cacher qu'à exposer.
        ['id' => '01a26957-98af-7dfb-a966-0844e08a37d3', 'title' => 'Building Microservices', 'author' => 'Sam Newman', 'isbn' => '9781492034025', 'type' => BookTypeEnum::MANUAL, 'tags' => [BookTagEnum::SOFTWARE_ARCHITECTURE, BookTagEnum::API]],
        // S01E15: La BD de l'invité, sujet de l'épisode.
        ['id' => '01a26957-98b2-7423-98ae-86a5cfe766f8', 'title' => "Ressources : un défi pour l'humanité", 'author' => 'Philippe Bihouix, Vincent Perriot', 'isbn' => '9782203275980', 'type' => BookTypeEnum::COMIC, 'tags' => [BookTagEnum::RESOURCES, BookTagEnum::ECOLOGY]],
        // S01E15: Le transcript dit « la fin des temps » d'Asimov.
        ['id' => '01a26957-98b2-7468-905a-56100a9bfcfc', 'title' => "La Fin de l'éternité", 'author' => 'Isaac Asimov', 'isbn' => '9782070779307', 'type' => BookTypeEnum::SCIENCE_FICTION, 'tags' => [BookTagEnum::TIME_TRAVEL]],
        // S01E15: 01:04:06, le meurtre sur Solaria, dans le cycle des robots.
        ['id' => '01a26957-98b2-748c-a90d-9a8ef8e1021e', 'title' => 'Face aux feux du soleil', 'author' => 'Isaac Asimov', 'isbn' => '9782290327944', 'type' => BookTypeEnum::SCIENCE_FICTION, 'tags' => [BookTagEnum::ROBOTS]],
        // S01E15: 00:12:53, le transcript dit « Sing ».
        ['id' => '01a26957-98b2-7522-9dc0-530bb62bb81e', 'title' => 'The Wandering Earth', 'author' => 'Liu Cixin', 'isbn' => '9781784978518', 'type' => BookTypeEnum::SCIENCE_FICTION, 'tags' => [BookTagEnum::SPACE]],
        // S01E15: 00:37:37, « c'est un truc que tu dis dans ton livre ».
        ['id' => '01a26957-98b2-7561-a5e1-d77a9f672e65', 'title' => "L'Âge des low tech", 'author' => 'Philippe Bihouix', 'isbn' => '9782021160727', 'type' => BookTypeEnum::ESSAY, 'tags' => [BookTagEnum::LOW_TECH, BookTagEnum::RESOURCES, BookTagEnum::ECOLOGY]],
        // S01E15: Seule SF qui traite correctement les limites physiques selon Mehdi.
        ['id' => '01a26957-98b2-757f-a189-c7becfe2e09b', 'title' => 'The Expanse', 'author' => 'James S. A. Corey', 'isbn' => '9780316129084', 'type' => BookTypeEnum::SCIENCE_FICTION, 'tags' => [BookTagEnum::SPACE, BookTagEnum::RESOURCES]],
        // S01E15: Traduit « La Faim du monde » (1948).
        ['id' => '01a26957-98b2-7599-a125-40be17292617', 'title' => 'Road to Survival', 'author' => 'William Vogt', 'isbn' => '9780548385166', 'type' => BookTypeEnum::ESSAY, 'tags' => [BookTagEnum::ECOLOGY, BookTagEnum::DEMOGRAPHY]],
        // S01E15: Traduit « La Planète au pillage » (1948).
        ['id' => '01a26957-98b2-75af-8691-5b66b92d4249', 'title' => 'Our Plundered Planet', 'author' => 'Fairfield Osborn', 'isbn' => '9780316666084', 'type' => BookTypeEnum::ESSAY, 'tags' => [BookTagEnum::ECOLOGY, BookTagEnum::RESOURCES]],
        // S01E15: Recommandé : l'histoire du déchet.
        ['id' => '01a26957-98b2-75c5-bee3-7eff10672d50', 'title' => 'Homo detritus', 'author' => 'Baptiste Monsaingeon', 'isbn' => '9782021352603', 'type' => BookTypeEnum::ESSAY, 'tags' => [BookTagEnum::WASTE, BookTagEnum::ECOLOGY]],
        // S01E15: Cité à la fin de l'épisode.
        ['id' => '01a26957-98b2-75db-8036-4f9ccaecfae0', 'title' => 'Utopia', 'author' => 'Thomas More', 'isbn' => '9780140449105', 'type' => BookTypeEnum::ESSAY, 'tags' => [BookTagEnum::PHILOSOPHY]],
        // S01E15: Peter Zeihan et la stabilisation de la population (01:03:20).
        ['id' => '01a26957-98b2-75f1-9a54-b04149fbb41d', 'title' => 'The End of the World Is Just the Beginning', 'author' => 'Peter Zeihan', 'isbn' => '9780063230477', 'type' => BookTypeEnum::ESSAY, 'tags' => [BookTagEnum::GEOPOLITICS, BookTagEnum::DEMOGRAPHY, BookTagEnum::GLOBALIZATION]],
        // S01E18: Le livre de l'invité, recommandé par Mehdi.
        ['id' => '01a26957-98b4-7d07-b817-b6257c9ccbcd', 'title' => 'La Parole aux machines', 'author' => 'Thibaut Giraud', 'isbn' => '9782246841654', 'type' => BookTypeEnum::SCIENCE, 'tags' => [BookTagEnum::AI, BookTagEnum::LANGUAGE]],
        // S01E19: Kathleen Hall Jamieson sur l'élection de Trump en 2016.
        ['id' => '01a26957-98b5-7ec0-af88-c78a4bea05bf', 'title' => 'Cyberwar', 'author' => 'Kathleen Hall Jamieson', 'isbn' => '9780190058838', 'type' => BookTypeEnum::ESSAY, 'tags' => [BookTagEnum::DISINFORMATION, BookTagEnum::DEMOCRACY]],
        // S01E19: Le livre dont l'auteur n'existe pas.
        ['id' => '01a26957-98b5-7f07-b4ed-b7ba6538af42', 'title' => 'Hypnocratie', 'author' => 'Jianwei Xun', 'isbn' => '9782487699151', 'type' => BookTypeEnum::ESSAY, 'tags' => [BookTagEnum::PHILOSOPHY, BookTagEnum::DISINFORMATION, BookTagEnum::AI]],
        ['id' => '01a26957-98b5-7f1e-a04e-dbfd7685535b', 'title' => 'Le Thomson TO7, saga du premier micro-ordinateur grand public français', 'author' => 'Michel Leduc', 'isbn' => '9782820818720', 'type' => BookTypeEnum::HISTORY, 'tags' => [BookTagEnum::COMPUTING_HISTORY]],
        // S01E21: Le livre d'Olivier Alexandre (version française et version anglaise augmentée).
        ['id' => '01a26957-98b7-7d0a-ba70-3292b2142218', 'title' => 'La Tech : Quand la Silicon Valley refait le monde', 'author' => 'Olivier Alexandre', 'isbn' => '9782021520187', 'type' => BookTypeEnum::ESSAY, 'tags' => [BookTagEnum::SILICON_VALLEY]],
        // S01E21: Le livre de Francesca Musiani avec Ksenia Ermoshina, chapitre sur Signal.
        ['id' => '01a26957-98b7-7d50-99f5-47de6e50588a', 'title' => 'Concealing for Freedom', 'author' => 'Ksenia Ermoshina, Francesca Musiani', 'isbn' => '9781912729227', 'type' => BookTypeEnum::ESSAY, 'tags' => [BookTagEnum::ENCRYPTION]],
        // S01E21: Cité par Mehdi en fin d'épisode.
        ['id' => '01a26957-98b7-7d66-a8dd-3ba0950e487d', 'title' => 'Technologies partout, démocratie nulle part', 'author' => 'Irénée Régnauld, Yaël Benayoun', 'isbn' => '9782364052024', 'type' => BookTypeEnum::ESSAY, 'tags' => [BookTagEnum::DEMOCRACY]],
        // S01E22: Thomas Friedman et l'imbrication des chaînes logistiques.
        ['id' => '01a26957-98b8-7c63-8601-cb961f0dae0e', 'title' => 'The World Is Flat', 'author' => 'Thomas L. Friedman', 'isbn' => '9780312425074', 'type' => BookTypeEnum::BUSINESS, 'tags' => [BookTagEnum::GLOBALIZATION]],
        // S01E26: Jeff Lawson (Twilio) sur le make or buy.
        ['id' => '01a26957-98bb-7ce2-9f88-caae80a732cd', 'title' => 'Ask Your Developer', 'author' => 'Jeff Lawson', 'isbn' => '9780063018297', 'type' => BookTypeEnum::BUSINESS, 'tags' => [BookTagEnum::API]],
        // S02E03: Cité par JB, qui déconseille de le lire.
        ['id' => '01a26957-98c1-7014-86bf-0390dd216c09', 'title' => 'The Cathedral & the Bazaar', 'author' => 'Eric S. Raymond', 'isbn' => '9781565927247', 'type' => BookTypeEnum::ESSAY, 'tags' => [BookTagEnum::OPEN_SOURCE]],
        // S02E04: Recommandé par l'invité : un radioamateur doit sauver le monde.
        ['id' => '01a26957-98c2-705b-ae1a-d1727e4bce5e', 'title' => 'Bug', 'author' => 'Enki Bilal', 'isbn' => '9782203105782', 'type' => BookTypeEnum::COMIC, 'tags' => [BookTagEnum::DYSTOPIA]],
        // S02E05: 00:34:28, le transcript dit « Selling to Robots » (60 % des achats recommandés par une IA d'ici 2030).
        ['id' => '01a26957-98c2-7f02-b008-1a4107ec1751', 'title' => 'When Machines Become Customers', 'author' => 'Don Scheibenreif, Mark Raskino', 'isbn' => '9798989080106', 'type' => BookTypeEnum::BUSINESS, 'tags' => [BookTagEnum::AI_AGENTS, BookTagEnum::COMMERCE]],
        ['id' => '01a26957-98c2-7f46-8c5d-5f6511360c26', 'title' => 'Selling to Machines: How to Build Products and Services for the AI Agents That Will Buy Them', 'author' => 'Vincent Okolie', 'isbn' => '9789786268248', 'type' => BookTypeEnum::BUSINESS, 'tags' => [BookTagEnum::AI_AGENTS, BookTagEnum::COMMERCE]],
        // S02E08: Référence du papier « Xen and the Art of Virtualization » (2003).
        ['id' => '01a26957-98c5-79d3-9b73-0a66c41e5439', 'title' => 'Zen and the Art of Motorcycle Maintenance', 'author' => 'Robert M. Pirsig', 'isbn' => '9780060839871', 'type' => BookTypeEnum::ESSAY, 'tags' => [BookTagEnum::PHILOSOPHY]],
        ['id' => '01a26957-98c6-7af7-bf85-b7fafa9a63a4', 'title' => "Dans la fabrique de la transition énergétique : une nouvelle histoire de l'électrification en France et en Europe de la fin du XIXe au cœur du XXIe siècle", 'author' => 'Christophe Bouneau (dir.)', 'isbn' => '9782385192402', 'type' => BookTypeEnum::HISTORY, 'tags' => [BookTagEnum::ENERGY]],
        // S02E12: Le livre de l'invité, sujet de l'épisode.
        ['id' => '01a26957-98c8-7dd2-be73-5a3ba5671662', 'title' => "De l'autre côté du tableau noir", 'author' => 'Hugo Duminil-Copin, Emmanuel Sander', 'isbn' => '9782021617092', 'type' => BookTypeEnum::SCIENCE, 'tags' => [BookTagEnum::MATHEMATICS]],
        // S02E12: Le livre des plus belles preuves, d'après l'idée d'Erdős.
        ['id' => '01a26957-98c8-7e17-a947-293a7e452a4a', 'title' => 'Proofs from THE BOOK', 'author' => 'Martin Aigner, Günter M. Ziegler', 'isbn' => '9783662572641', 'type' => BookTypeEnum::SCIENCE, 'tags' => [BookTagEnum::MATHEMATICS]],
    ];
}
