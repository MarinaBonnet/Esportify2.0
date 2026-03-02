<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260302150100 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE player_stat (id INT AUTO_INCREMENT NOT NULL, matches_played INT NOT NULL, wins INT NOT NULL, losses INT NOT NULL, kills INT NOT NULL, deaths INT NOT NULL, assists INT NOT NULL, ratio DOUBLE PRECISION NOT NULL, player_id INT NOT NULL, UNIQUE INDEX UNIQ_82A2AF1299E6F5DF (player_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE player_stat ADD CONSTRAINT FK_82A2AF1299E6F5DF FOREIGN KEY (player_id) REFERENCES player (id)');
        $this->addSql('ALTER TABLE player DROP stats');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE player_stat DROP FOREIGN KEY FK_82A2AF1299E6F5DF');
        $this->addSql('DROP TABLE player_stat');
        $this->addSql('ALTER TABLE player ADD stats VARCHAR(255) DEFAULT NULL');
    }
}
