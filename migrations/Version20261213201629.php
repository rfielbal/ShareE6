<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261213201629 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Relie les fichiers aux destinataires et aligne les noms des index des amitiés sur Doctrine.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE user_fichier (fichier_id INT NOT NULL, user_id INT NOT NULL, INDEX IDX_C37B4B15F915CFE (fichier_id), INDEX IDX_C37B4B15A76ED395 (user_id), PRIMARY KEY (fichier_id, user_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE user_fichier ADD CONSTRAINT FK_C37B4B15F915CFE FOREIGN KEY (fichier_id) REFERENCES fichier (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE user_fichier ADD CONSTRAINT FK_C37B4B15A76ED395 FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE CASCADE');
        // MariaDB 10.3 ne prend pas en charge RENAME INDEX.
        $this->addSql('ALTER TABLE user_demande DROP INDEX idx_demande_source, ADD INDEX IDX_7E99C9AFA76ED395 (user_id)');
        $this->addSql('ALTER TABLE user_demande DROP INDEX idx_demande_cible, ADD INDEX IDX_7E99C9AF4C21AB48 (demander_id)');
        $this->addSql('ALTER TABLE user_accepter DROP INDEX idx_accepter_source, ADD INDEX IDX_6244A71FA76ED395 (user_id)');
        $this->addSql('ALTER TABLE user_accepter DROP INDEX idx_accepter_cible, ADD INDEX IDX_6244A71F48D7472D (accepter_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE user_fichier DROP FOREIGN KEY FK_C37B4B15F915CFE');
        $this->addSql('ALTER TABLE user_fichier DROP FOREIGN KEY FK_C37B4B15A76ED395');
        $this->addSql('DROP TABLE user_fichier');
        $this->addSql('ALTER TABLE user_accepter DROP INDEX idx_6244a71f48d7472d, ADD INDEX IDX_ACCEPTER_CIBLE (accepter_id)');
        $this->addSql('ALTER TABLE user_accepter DROP INDEX idx_6244a71fa76ed395, ADD INDEX IDX_ACCEPTER_SOURCE (user_id)');
        $this->addSql('ALTER TABLE user_demande DROP INDEX idx_7e99c9af4c21ab48, ADD INDEX IDX_DEMANDE_CIBLE (demander_id)');
        $this->addSql('ALTER TABLE user_demande DROP INDEX idx_7e99c9afa76ed395, ADD INDEX IDX_DEMANDE_SOURCE (user_id)');
    }
}
