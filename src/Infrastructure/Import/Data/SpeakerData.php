<?php

declare(strict_types=1);

namespace App\Infrastructure\Import\Data;

use App\Domain\Enum\SpeakerRoleEnum;

/**
 * An episode refers to a speaker by "first name last name".
 */
final class SpeakerData
{
    public const array OWNERS = [
        'Jean-Baptiste Kempf',
        'Mehdi Medjaoui',
        'Steeve Morin',
    ];

    /**
     * @var list<array{id: string, firstName: string, lastName: string, role: SpeakerRoleEnum, handle: ?string}>
     */
    public const array ROWS = [
        ['id' => '01a26957-98a1-78f5-9274-b533a3e11551', 'firstName' => 'Jean-Baptiste', 'lastName' => 'Kempf', 'role' => SpeakerRoleEnum::OWNER, 'handle' => '@jbkempf'],
        ['id' => '01a26957-98a1-7b8d-bcea-fa37767607e2', 'firstName' => 'Mehdi', 'lastName' => 'Medjaoui', 'role' => SpeakerRoleEnum::OWNER, 'handle' => '@medjawii'],
        ['id' => '01a26957-98a1-7bb5-9e5e-b41b094dc34a', 'firstName' => 'Steeve', 'lastName' => 'Morin', 'role' => SpeakerRoleEnum::OWNER, 'handle' => '@steeve'],
        ['id' => '01a26957-98a9-77de-9660-43c48af193f5', 'firstName' => 'Neil', 'lastName' => 'Zeghidour', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a26957-98ac-7ce4-bfe8-2f9cee4ba5f1', 'firstName' => 'Anastasia', 'lastName' => 'Stasenko', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a26957-98ad-7df4-a191-ecc61d5442a1', 'firstName' => 'Samuel', 'lastName' => 'Paccoud', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a26957-98ae-788a-88dd-2d70b5e17f26', 'firstName' => 'Laurent', 'lastName' => 'Fressinet', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a26957-98b1-7073-9924-21ef5edf4c94', 'firstName' => 'Gaël', 'lastName' => 'Duval', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a26957-98b1-7b06-8a4a-3f91dd8a246a', 'firstName' => 'Philippe', 'lastName' => 'Bihouix', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a26957-98b4-763d-b418-859944d82bef', 'firstName' => 'Thibaut', 'lastName' => 'Giraud', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a26957-98b5-75b8-a420-381f151993b6', 'firstName' => 'Tariq', 'lastName' => 'Krim', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a26957-98b7-747f-b3a1-5f87355dbb69', 'firstName' => 'Francesca', 'lastName' => 'Musiani', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a26957-98b7-74b6-85bd-df4487d05d29', 'firstName' => 'Olivier', 'lastName' => 'Alexandre', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a26957-98b9-750c-a296-60ca79c1acef', 'firstName' => 'Romain', 'lastName' => 'Huet', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a26957-98b9-7f31-82e4-947a7aa761c9', 'firstName' => 'Christophe', 'lastName' => 'Henner', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a26957-98ba-7a10-b4c5-039ceb452bc6', 'firstName' => 'Valentin', 'lastName' => 'Chaput', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a26957-98bb-74c6-a4e1-f23f036862c8', 'firstName' => 'Meriem', 'lastName' => 'Berkane', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a26957-98bb-74fc-964e-eb32ab5689ba', 'firstName' => 'Romain', 'lastName' => 'Taillade', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a26957-98bc-7587-8e01-34568e45171e', 'firstName' => 'Matthieu', 'lastName' => 'Grymonprez', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a26957-98bd-791b-aedd-a0db1ddcc11c', 'firstName' => 'Gilles', 'lastName' => 'Chehade', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a26957-98bd-796c-b761-4529e7b8d299', 'firstName' => 'Julien', 'lastName' => 'Mangeard', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a26957-98be-7760-bd10-2d851b958ec5', 'firstName' => 'Yann', 'lastName' => 'LeCun', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a26957-98c0-71a7-ac95-206c54b7b4f1', 'firstName' => 'Rémi', 'lastName' => 'Cadène', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a26957-98c1-78d4-9243-882ac7e96c2f', 'firstName' => 'Gaël', 'lastName' => 'Musquet', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a26957-98c3-79a9-a411-5ff59d3d72e6', 'firstName' => 'Myriam', 'lastName' => 'Terristi', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a26957-98c3-79de-9d7d-923ae1398783', 'firstName' => 'Félix', 'lastName' => 'Raimundo', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a26957-98c3-79ef-9da0-00c078178db9', 'firstName' => 'Alexandre', 'lastName' => 'Duval', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a26957-98c3-79fc-9063-1a1cf6fc8eee', 'firstName' => 'Geoffrey', 'lastName' => 'Négiar', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a26957-98c3-7a08-95ff-ff1d926b6fbe', 'firstName' => 'Andrea', 'lastName' => 'Jacquemin', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a26957-98c5-7309-a5f7-a8a006c9009e', 'firstName' => 'Olivier', 'lastName' => 'Lambert', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a26957-98c6-7270-a350-fb602c2eeac0', 'firstName' => 'Boris', 'lastName' => 'Dolley', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a26957-98c7-747d-b4c4-155129293815', 'firstName' => 'Alexandre', 'lastName' => 'Daubois', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a26957-98c8-769a-97e9-56d260e9d0ca', 'firstName' => 'Hugo', 'lastName' => 'Duminil-Copin', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a27aa4-8c5c-7024-bf0f-74ba722f7829', 'firstName' => 'Julien', 'lastName' => 'Welmant', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a2b1e6-942e-7880-acf6-8e86a3fd35b6', 'firstName' => 'Jérôme', 'lastName' => 'Grondin', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a2b1e6-9430-7ad6-b186-ca63ff82010c', 'firstName' => 'Adnan', 'lastName' => 'Aita', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a2b1e6-9432-7c7b-b1c5-b386a95eb7df', 'firstName' => 'Marek', 'lastName' => 'Kalnik', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a2b1e6-9434-7eb3-a5d3-4738f3a4c37b', 'firstName' => 'Céline', 'lastName' => 'Bayer', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a2cb33-d021-7c3a-96d7-b0cda87cf765', 'firstName' => 'Evelyne', 'lastName' => 'Notton', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a2cb33-d021-7c7e-96d7-b0cda8eae487', 'firstName' => 'Alain', 'lastName' => 'Buzzacaro', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a2cb33-d021-7c8a-96d7-b0cda9537b03', 'firstName' => 'Mathieu', 'lastName' => 'Blumberg', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
        ['id' => '01a2cb33-d021-7c92-96d7-b0cda9d25357', 'firstName' => 'Dorra', 'lastName' => 'Bartaguiz', 'role' => SpeakerRoleEnum::GUEST, 'handle' => null],
    ];
}
