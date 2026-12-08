<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261208172007 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create the books table and the episode_books join table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE books (title VARCHAR(255) NOT NULL, author VARCHAR(255) NOT NULL, isbn VARCHAR(255) DEFAULT NULL, id UUID NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, deleted_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX uniq_books_isbn ON books (isbn) WHERE (deleted_at IS NULL)');
        $this->addSql('CREATE TABLE episode_books (episode_id UUID NOT NULL, book_id UUID NOT NULL, PRIMARY KEY (episode_id, book_id))');
        $this->addSql('CREATE INDEX IDX_7111DCC6362B62A0 ON episode_books (episode_id)');
        $this->addSql('CREATE INDEX IDX_7111DCC616A2B381 ON episode_books (book_id)');
        $this->addSql('ALTER TABLE episode_books ADD CONSTRAINT FK_7111DCC6362B62A0 FOREIGN KEY (episode_id) REFERENCES episodes (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE episode_books ADD CONSTRAINT FK_7111DCC616A2B381 FOREIGN KEY (book_id) REFERENCES books (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE episode_books DROP CONSTRAINT FK_7111DCC6362B62A0');
        $this->addSql('ALTER TABLE episode_books DROP CONSTRAINT FK_7111DCC616A2B381');
        $this->addSql('DROP TABLE books');
        $this->addSql('DROP TABLE episode_books');
    }
}
