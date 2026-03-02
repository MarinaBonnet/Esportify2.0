<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260302185545 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE game_match ADD referee_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE game_match ADD CONSTRAINT FK_4868BC8A4A087CA2 FOREIGN KEY (referee_id) REFERENCES player (id)');
        $this->addSql('CREATE INDEX IDX_4868BC8A4A087CA2 ON game_match (referee_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE game_match DROP FOREIGN KEY FK_4868BC8A4A087CA2');
        $this->addSql('DROP INDEX IDX_4868BC8A4A087CA2 ON game_match');
        $this->addSql('ALTER TABLE game_match DROP referee_id');
    }
}
