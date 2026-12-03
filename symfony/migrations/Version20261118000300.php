<?php

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261118000300 extends AbstractMigration
{
    /**
     * @return string
     */
    public function getDescription(): string { return 'Клієнти, авто, ремонти та запчастини автосервісу'; }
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
        $clients=$schema->createTable('clients');
        $clients->addColumn('id','integer',['autoincrement'=>true]);
        $clients->setPrimaryKey(['id']);
        $clients->addColumn('name','string', ['length'=>100]);
        $clients->addColumn('phone','string', ['length'=>16]);
        $clients->addUniqueIndex(['phone'],'uniq_clients_phone');
        $clients->addColumn('email','string', ['length'=>120,'notnull'=>false]);

        $cars=$schema->createTable('cars');
        $cars->addColumn('id','integer',['autoincrement'=>true]);
        $cars->setPrimaryKey(['id']);
        $cars->addColumn('client_id','integer');
        $cars->addForeignKeyConstraint('clients',['client_id'],['id'],['onDelete'=>'RESTRICT']);
        $cars->addColumn('brand','string', ['length'=>40]);
        $cars->addColumn('model','string', ['length'=>60]);
        $cars->addColumn('plate','string', ['length'=>15]);
        $cars->addUniqueIndex(['plate'],'uniq_cars_plate');
        $cars->addColumn('year','integer');
        $cars->addColumn('vin','string', ['length'=>17,'notnull'=>false]);
        $cars->addUniqueIndex(['vin'],'uniq_cars_vin');

        $repairs=$schema->createTable('repairs');
        $repairs->addColumn('id','integer',['autoincrement'=>true]);
        $repairs->setPrimaryKey(['id']);
        $repairs->addColumn('car_id','integer');
        $repairs->addForeignKeyConstraint('cars',['car_id'],['id'],['onDelete'=>'RESTRICT']);
        $repairs->addColumn('service_id','integer');
        $repairs->addForeignKeyConstraint('services',['service_id'],['id'],['onDelete'=>'RESTRICT']);
        $repairs->addColumn('repair_date','date_immutable');
        $repairs->addColumn('status','string', ['length'=>20]);
        $repairs->addColumn('price','decimal', ['precision'=>10,'scale'=>2]);
        $repairs->addColumn('notes','text');

        $parts=$schema->createTable('parts');
        $parts->addColumn('id','integer',['autoincrement'=>true]);
        $parts->setPrimaryKey(['id']);
        $parts->addColumn('name','string', ['length'=>100]);
        $parts->addColumn('code','string', ['length'=>40]);
        $parts->addUniqueIndex(['code'],'uniq_parts_code');
        $parts->addColumn('price','decimal', ['precision'=>10,'scale'=>2]);
        $parts->addColumn('stock','integer');

        $repair_parts=$schema->createTable('repair_parts');
        $repair_parts->addColumn('id','integer',['autoincrement'=>true]);
        $repair_parts->setPrimaryKey(['id']);
        $repair_parts->addColumn('repair_id','integer');
        $repair_parts->addForeignKeyConstraint('repairs',['repair_id'],['id'],['onDelete'=>'RESTRICT']);
        $repair_parts->addColumn('part_id','integer');
        $repair_parts->addForeignKeyConstraint('parts',['part_id'],['id'],['onDelete'=>'RESTRICT']);
        $repair_parts->addColumn('quantity','integer');
        $repair_parts->addColumn('price','decimal', ['precision'=>10,'scale'=>2]);
        $repair_parts->addUniqueIndex(['repair_id','part_id'],'uniq_repair_part');

    }

    /**
     * @param Schema $schema
     * @return void
     */
    public function down(Schema $schema): void
    {
        $schema->dropTable('repair_parts');
        $schema->dropTable('parts');
        $schema->dropTable('repairs');
        $schema->dropTable('cars');
        $schema->dropTable('clients');
    }
}
