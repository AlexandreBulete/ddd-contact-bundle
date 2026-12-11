<?php

declare(strict_types=1);

namespace AlexandreBulete\DddContactBundle\Infrastructure\Doctrine\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\DBAL\Types\Types;
use Doctrine\Migrations\AbstractMigration;

/**
 * How long a message is kept, set in the back office. Empty for the existing
 * settings: every message kept, as before.
 */
final class Version20261211100000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Contact: how long a message is kept.';
    }

    public function up(Schema $schema): void
    {
        $schema->getTable('contact_settings')->addColumn('retention_months', Types::INTEGER, ['notnull' => false]);
    }

    public function down(Schema $schema): void
    {
        $schema->getTable('contact_settings')->dropColumn('retention_months');
    }
}
