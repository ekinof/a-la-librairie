<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261212110000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Drop the podcasts table: the app covers only "À la French"';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE episodes DROP CONSTRAINT FK_7DD55EDD786136AB');
        $this->addSql('DROP INDEX uniq_episodes_podcast_short_title');
        $this->addSql('DROP INDEX IDX_7DD55EDD786136AB');
        $this->addSql('ALTER TABLE episodes DROP podcast_id');
        $this->addSql('DROP TABLE podcasts');
        $this->addSql('CREATE UNIQUE INDEX uniq_episodes_short_title ON episodes (short_title) WHERE (deleted_at IS NULL)');
    }

    public function down(Schema $schema): void
    {
        $this->throwIrreversibleMigrationException('The podcast of each episode is lost.');
    }
}
