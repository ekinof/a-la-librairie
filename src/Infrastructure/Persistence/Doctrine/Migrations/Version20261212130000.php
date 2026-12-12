<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * The existing books get no type and no tags. app:data:import fills them in.
 */
final class Version20261212130000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add the type and the tags of the books';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE books ADD type VARCHAR(255) DEFAULT NULL');
        $this->addSql("ALTER TABLE books ADD tags JSONB DEFAULT '[]' NOT NULL");
        $this->addSql('ALTER TABLE books ALTER tags DROP DEFAULT');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE books DROP type');
        $this->addSql('ALTER TABLE books DROP tags');
    }
}
