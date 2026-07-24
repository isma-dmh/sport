<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260709090150 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Ajout de like';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE user_joueur_like (joueur_id INT NOT NULL, user_id INT NOT NULL, INDEX IDX_BDEA558EA9E2D76C (joueur_id), INDEX IDX_BDEA558EA76ED395 (user_id), PRIMARY KEY (joueur_id, user_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE user_joueur_like ADD CONSTRAINT FK_BDEA558EA9E2D76C FOREIGN KEY (joueur_id) REFERENCES joueurs (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE user_joueur_like ADD CONSTRAINT FK_BDEA558EA76ED395 FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE comments ADD CONSTRAINT FK_5F9E962AF675F31B FOREIGN KEY (author_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE comments ADD CONSTRAINT FK_5F9E962AA9E2D76C FOREIGN KEY (joueur_id) REFERENCES joueurs (id)');
        $this->addSql('ALTER TABLE joueurs ADD CONSTRAINT FK_F0FD889DA76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE reset_password_request ADD CONSTRAINT FK_7CE748AA76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE user_joueur_like DROP FOREIGN KEY FK_BDEA558EA9E2D76C');
        $this->addSql('ALTER TABLE user_joueur_like DROP FOREIGN KEY FK_BDEA558EA76ED395');
        $this->addSql('DROP TABLE user_joueur_like');
        $this->addSql('ALTER TABLE comments DROP FOREIGN KEY FK_5F9E962AF675F31B');
        $this->addSql('ALTER TABLE comments DROP FOREIGN KEY FK_5F9E962AA9E2D76C');
        $this->addSql('ALTER TABLE joueurs DROP FOREIGN KEY FK_F0FD889DA76ED395');
        $this->addSql('ALTER TABLE reset_password_request DROP FOREIGN KEY FK_7CE748AA76ED395');
    }
}
