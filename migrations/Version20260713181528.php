<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260713181528 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Ajout de VichUploader';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE comments ADD CONSTRAINT FK_5F9E962AF675F31B FOREIGN KEY (author_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE comments ADD CONSTRAINT FK_5F9E962AA9E2D76C FOREIGN KEY (joueur_id) REFERENCES joueurs (id)');
        $this->addSql('ALTER TABLE joueurs ADD image_name VARCHAR(255) DEFAULT NULL, ADD image_size INT DEFAULT NULL, ADD updated_at DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE joueurs ADD CONSTRAINT FK_F0FD889DA76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE user_joueur_like ADD CONSTRAINT FK_BDEA558EA9E2D76C FOREIGN KEY (joueur_id) REFERENCES joueurs (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE user_joueur_like ADD CONSTRAINT FK_BDEA558EA76ED395 FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE reset_password_request ADD CONSTRAINT FK_7CE748AA76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE comments DROP FOREIGN KEY FK_5F9E962AF675F31B');
        $this->addSql('ALTER TABLE comments DROP FOREIGN KEY FK_5F9E962AA9E2D76C');
        $this->addSql('ALTER TABLE joueurs DROP FOREIGN KEY FK_F0FD889DA76ED395');
        $this->addSql('ALTER TABLE joueurs DROP image_name, DROP image_size, DROP updated_at');
        $this->addSql('ALTER TABLE reset_password_request DROP FOREIGN KEY FK_7CE748AA76ED395');
        $this->addSql('ALTER TABLE user_joueur_like DROP FOREIGN KEY FK_BDEA558EA9E2D76C');
        $this->addSql('ALTER TABLE user_joueur_like DROP FOREIGN KEY FK_BDEA558EA76ED395');
    }
}
