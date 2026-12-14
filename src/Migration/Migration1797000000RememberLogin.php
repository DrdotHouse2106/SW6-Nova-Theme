<?php declare(strict_types=1);

namespace Nova\NovaTheme\Migration;

use Doctrine\DBAL\Connection;
use Shopware\Core\Framework\Migration\MigrationStep;

/** Tabelle für „Angemeldet bleiben“: nur der SHA-256-Hash des Tokens wird gespeichert. */
class Migration1797000000RememberLogin extends MigrationStep
{
    public function getCreationTimestamp(): int
    {
        return 1797000000;
    }

    public function update(Connection $connection): void
    {
        $connection->executeStatement('
            CREATE TABLE IF NOT EXISTS `nova_remember_login` (
                `token_hash` CHAR(64) NOT NULL,
                `customer_id` BINARY(16) NOT NULL,
                `sales_channel_id` BINARY(16) NOT NULL,
                `expires_at` DATETIME(3) NOT NULL,
                PRIMARY KEY (`token_hash`),
                KEY `idx.nova_remember_login.customer` (`customer_id`),
                CONSTRAINT `fk.nova_remember_login.customer_id` FOREIGN KEY (`customer_id`)
                    REFERENCES `customer` (`id`) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ');
    }
}
