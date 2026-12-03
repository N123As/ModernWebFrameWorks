<?php

namespace App\Tests;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

abstract class DbTestCase extends WebTestCase
{
    protected KernelBrowser $client;

    /**
     * @return void
     */
    protected function setUp(): void
    {
        $this->client=static::createClient();
        $em=static::getContainer()->get(EntityManagerInterface::class);
        $db=$em->getConnection()->getDatabase();
        if(self::$kernel->getEnvironment()!='test' || !str_ends_with($db,'_test')) throw new \RuntimeException('Use a separate MySQL test database.');
        $meta=$em->getMetadataFactory()->getAllMetadata();
        $tool=new SchemaTool($em);
        $tool->dropSchema($meta);
        $tool->createSchema($meta);
    }
}
