<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260304151432 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE tournament ADD banner_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE tournament ADD CONSTRAINT FK_BD5FB8D9684EC833 FOREIGN KEY (banner_id) REFERENCES media (id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_BD5FB8D9684EC833 ON tournament (banner_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE tournament DROP FOREIGN KEY FK_BD5FB8D9684EC833');
        $this->addSql('DROP INDEX UNIQ_BD5FB8D9684EC833 ON tournament');
        $this->addSql('ALTER TABLE tournament DROP banner_id');
    }
}
