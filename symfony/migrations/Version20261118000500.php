<?php
namespace DoctrineMigrations;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;
final class Version20261118000500 extends AbstractMigration
{
    /**
     * @return bool
     */
    public function isTransactional(): bool { return false; }
    /**
     * @param Schema $schema
     * @return void
     */
    public function up(Schema $schema): void {
        $this->addSql("CREATE TABLE users (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(100) NOT NULL, email VARCHAR(180) NOT NULL, password VARCHAR(255) NOT NULL, role VARCHAR(16) NOT NULL, token_version INT DEFAULT 0 NOT NULL, UNIQUE INDEX uniq_users_email (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE=InnoDB");
    }
    /**
     * @param Schema $schema
     * @return void
     */
    public function down(Schema $schema): void { $this->addSql('DROP TABLE users'); }
}
