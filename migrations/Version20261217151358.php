<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261217151358 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add password, roles and unique email to employe';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE employe ADD password VARCHAR(255) NOT NULL, ADD roles JSON NOT NULL');
        $this->addSql('UPDATE employe SET roles = \'[]\'');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL ON employe (email)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP INDEX UNIQ_IDENTIFIER_EMAIL ON employe');
        $this->addSql('ALTER TABLE employe DROP password, DROP roles');
    }

    public function isTransactional(): bool
    {
        return false;
    }
}
