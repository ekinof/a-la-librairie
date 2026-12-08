<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261208171817 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create the episodes table and the episode_speakers join table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE episodes (title VARCHAR(255) NOT NULL, short_title VARCHAR(255) NOT NULL, slug VARCHAR(255) NOT NULL, youtube_url VARCHAR(255) NOT NULL, date DATE NOT NULL, location VARCHAR(255) DEFAULT NULL, id UUID NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, deleted_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, podcast_id UUID NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX uniq_episodes_slug ON episodes (slug) WHERE (deleted_at IS NULL)');
        $this->addSql('CREATE UNIQUE INDEX uniq_episodes_podcast_short_title ON episodes (podcast_id, short_title) WHERE (deleted_at IS NULL)');
        $this->addSql('CREATE INDEX IDX_7DD55EDD786136AB ON episodes (podcast_id)');
        $this->addSql('CREATE TABLE episode_speakers (episode_id UUID NOT NULL, speaker_id UUID NOT NULL, PRIMARY KEY (episode_id, speaker_id))');
        $this->addSql('CREATE INDEX IDX_E846326C362B62A0 ON episode_speakers (episode_id)');
        $this->addSql('CREATE INDEX IDX_E846326CD04A0F27 ON episode_speakers (speaker_id)');
        $this->addSql('ALTER TABLE episodes ADD CONSTRAINT FK_7DD55EDD786136AB FOREIGN KEY (podcast_id) REFERENCES podcasts (id) NOT DEFERRABLE');
        $this->addSql('ALTER TABLE episode_speakers ADD CONSTRAINT FK_E846326C362B62A0 FOREIGN KEY (episode_id) REFERENCES episodes (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE episode_speakers ADD CONSTRAINT FK_E846326CD04A0F27 FOREIGN KEY (speaker_id) REFERENCES speakers (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE episodes DROP CONSTRAINT FK_7DD55EDD786136AB');
        $this->addSql('ALTER TABLE episode_speakers DROP CONSTRAINT FK_E846326C362B62A0');
        $this->addSql('ALTER TABLE episode_speakers DROP CONSTRAINT FK_E846326CD04A0F27');
        $this->addSql('DROP TABLE episodes');
        $this->addSql('DROP TABLE episode_speakers');
    }
}
