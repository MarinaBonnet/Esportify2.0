<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260227213932 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE bracket (id INT AUTO_INCREMENT NOT NULL, tournament_id INT NOT NULL, UNIQUE INDEX UNIQ_410E266E33D1A3E7 (tournament_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE game_event (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(100) NOT NULL, short_name VARCHAR(20) DEFAULT NULL, genre VARCHAR(50) DEFAULT NULL, plateform VARCHAR(50) DEFAULT NULL, logo VARCHAR(255) DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE game_match (id INT AUTO_INCREMENT NOT NULL, scheduled_at DATETIME NOT NULL, status VARCHAR(20) NOT NULL, score VARCHAR(50) DEFAULT NULL, tournament_id INT NOT NULL, team_a_id INT NOT NULL, team_b_id INT NOT NULL, round_id INT DEFAULT NULL, INDEX IDX_4868BC8A33D1A3E7 (tournament_id), INDEX IDX_4868BC8AEA3FA723 (team_a_id), INDEX IDX_4868BC8AF88A08CD (team_b_id), INDEX IDX_4868BC8AA6005CA0 (round_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE player (id INT AUTO_INCREMENT NOT NULL, pseudo VARCHAR(50) NOT NULL, stats VARCHAR(255) DEFAULT NULL, user_id INT NOT NULL, team_id INT NOT NULL, UNIQUE INDEX UNIQ_98197A65A76ED395 (user_id), INDEX IDX_98197A65296CD8AE (team_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE registration (id INT AUTO_INCREMENT NOT NULL, created_at DATETIME NOT NULL, status VARCHAR(20) NOT NULL, tournament_id INT NOT NULL, team_id INT NOT NULL, INDEX IDX_62A8A7A733D1A3E7 (tournament_id), INDEX IDX_62A8A7A7296CD8AE (team_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE role (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(50) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE round (id INT AUTO_INCREMENT NOT NULL, round_number INT NOT NULL, tournament_id INT NOT NULL, bracket_id INT NOT NULL, INDEX IDX_C5EEEA3433D1A3E7 (tournament_id), INDEX IDX_C5EEEA346E8D78 (bracket_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE score (id INT AUTO_INCREMENT NOT NULL, value INT NOT NULL, map_name VARCHAR(100) DEFAULT NULL, kills INT DEFAULT NULL, deaths INT DEFAULT NULL, assists INT DEFAULT NULL, created_at DATETIME NOT NULL, game_match_id INT NOT NULL, team_id INT NOT NULL, INDEX IDX_3299375181FA53F0 (game_match_id), INDEX IDX_32993751296CD8AE (team_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE team (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(50) NOT NULL, logo VARCHAR(255) DEFAULT NULL, created_at DATETIME NOT NULL, captain_id INT DEFAULT NULL, INDEX IDX_C4E0A61F3346729B (captain_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE tournament (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(100) NOT NULL, star_date DATETIME NOT NULL, end_date DATETIME DEFAULT NULL, game_event_id INT DEFAULT NULL, INDEX IDX_BD5FB8D9DAB317AD (game_event_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE tournament_team (tournament_id INT NOT NULL, team_id INT NOT NULL, INDEX IDX_F36D142133D1A3E7 (tournament_id), INDEX IDX_F36D1421296CD8AE (team_id), PRIMARY KEY (tournament_id, team_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE bracket ADD CONSTRAINT FK_410E266E33D1A3E7 FOREIGN KEY (tournament_id) REFERENCES tournament (id)');
        $this->addSql('ALTER TABLE game_match ADD CONSTRAINT FK_4868BC8A33D1A3E7 FOREIGN KEY (tournament_id) REFERENCES tournament (id)');
        $this->addSql('ALTER TABLE game_match ADD CONSTRAINT FK_4868BC8AEA3FA723 FOREIGN KEY (team_a_id) REFERENCES team (id)');
        $this->addSql('ALTER TABLE game_match ADD CONSTRAINT FK_4868BC8AF88A08CD FOREIGN KEY (team_b_id) REFERENCES team (id)');
        $this->addSql('ALTER TABLE game_match ADD CONSTRAINT FK_4868BC8AA6005CA0 FOREIGN KEY (round_id) REFERENCES round (id)');
        $this->addSql('ALTER TABLE player ADD CONSTRAINT FK_98197A65A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE player ADD CONSTRAINT FK_98197A65296CD8AE FOREIGN KEY (team_id) REFERENCES team (id)');
        $this->addSql('ALTER TABLE registration ADD CONSTRAINT FK_62A8A7A733D1A3E7 FOREIGN KEY (tournament_id) REFERENCES tournament (id)');
        $this->addSql('ALTER TABLE registration ADD CONSTRAINT FK_62A8A7A7296CD8AE FOREIGN KEY (team_id) REFERENCES team (id)');
        $this->addSql('ALTER TABLE round ADD CONSTRAINT FK_C5EEEA3433D1A3E7 FOREIGN KEY (tournament_id) REFERENCES tournament (id)');
        $this->addSql('ALTER TABLE round ADD CONSTRAINT FK_C5EEEA346E8D78 FOREIGN KEY (bracket_id) REFERENCES bracket (id)');
        $this->addSql('ALTER TABLE score ADD CONSTRAINT FK_3299375181FA53F0 FOREIGN KEY (game_match_id) REFERENCES game_match (id)');
        $this->addSql('ALTER TABLE score ADD CONSTRAINT FK_32993751296CD8AE FOREIGN KEY (team_id) REFERENCES team (id)');
        $this->addSql('ALTER TABLE team ADD CONSTRAINT FK_C4E0A61F3346729B FOREIGN KEY (captain_id) REFERENCES player (id)');
        $this->addSql('ALTER TABLE tournament ADD CONSTRAINT FK_BD5FB8D9DAB317AD FOREIGN KEY (game_event_id) REFERENCES game_event (id)');
        $this->addSql('ALTER TABLE tournament_team ADD CONSTRAINT FK_F36D142133D1A3E7 FOREIGN KEY (tournament_id) REFERENCES tournament (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE tournament_team ADD CONSTRAINT FK_F36D1421296CD8AE FOREIGN KEY (team_id) REFERENCES team (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE bracket DROP FOREIGN KEY FK_410E266E33D1A3E7');
        $this->addSql('ALTER TABLE game_match DROP FOREIGN KEY FK_4868BC8A33D1A3E7');
        $this->addSql('ALTER TABLE game_match DROP FOREIGN KEY FK_4868BC8AEA3FA723');
        $this->addSql('ALTER TABLE game_match DROP FOREIGN KEY FK_4868BC8AF88A08CD');
        $this->addSql('ALTER TABLE game_match DROP FOREIGN KEY FK_4868BC8AA6005CA0');
        $this->addSql('ALTER TABLE player DROP FOREIGN KEY FK_98197A65A76ED395');
        $this->addSql('ALTER TABLE player DROP FOREIGN KEY FK_98197A65296CD8AE');
        $this->addSql('ALTER TABLE registration DROP FOREIGN KEY FK_62A8A7A733D1A3E7');
        $this->addSql('ALTER TABLE registration DROP FOREIGN KEY FK_62A8A7A7296CD8AE');
        $this->addSql('ALTER TABLE round DROP FOREIGN KEY FK_C5EEEA3433D1A3E7');
        $this->addSql('ALTER TABLE round DROP FOREIGN KEY FK_C5EEEA346E8D78');
        $this->addSql('ALTER TABLE score DROP FOREIGN KEY FK_3299375181FA53F0');
        $this->addSql('ALTER TABLE score DROP FOREIGN KEY FK_32993751296CD8AE');
        $this->addSql('ALTER TABLE team DROP FOREIGN KEY FK_C4E0A61F3346729B');
        $this->addSql('ALTER TABLE tournament DROP FOREIGN KEY FK_BD5FB8D9DAB317AD');
        $this->addSql('ALTER TABLE tournament_team DROP FOREIGN KEY FK_F36D142133D1A3E7');
        $this->addSql('ALTER TABLE tournament_team DROP FOREIGN KEY FK_F36D1421296CD8AE');
        $this->addSql('DROP TABLE bracket');
        $this->addSql('DROP TABLE game_event');
        $this->addSql('DROP TABLE game_match');
        $this->addSql('DROP TABLE player');
        $this->addSql('DROP TABLE registration');
        $this->addSql('DROP TABLE role');
        $this->addSql('DROP TABLE round');
        $this->addSql('DROP TABLE score');
        $this->addSql('DROP TABLE team');
        $this->addSql('DROP TABLE tournament');
        $this->addSql('DROP TABLE tournament_team');
    }
}
