<?php

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261118000100 extends AbstractMigration
{
    /**
     * @return string
     */
    public function getDescription(): string { return 'Таблиця послуг автосервісу'; }

    /**
     * @return bool
     */
    public function isTransactional(): bool { return false; }

    /**
     * @param Schema $schema
     * @return void
     */
    public function up(Schema $schema): void
    {
        $table=$schema->createTable('services');
        $table->addColumn('id','integer',['autoincrement'=>true]);
        $table->addColumn('name','string',['length'=>100]);
        $table->addColumn('description','text');
        $table->addColumn('price','decimal',['precision'=>10,'scale'=>2]);
        $table->addColumn('duration','integer');
        $table->setPrimaryKey(['id']);
    }

    /**
     * @param Schema $schema
     * @return void
     */
    public function down(Schema $schema): void
    {
        $schema->dropTable('services');
    }
}
