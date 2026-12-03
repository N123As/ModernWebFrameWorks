<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class TestControllerTest extends WebTestCase
{
    /**
     * @return void
     */
    public function testPageIsRenderedByController(): void
    {
        $client = static::createClient();
        $client->request('GET', '/test');
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h2', 'Symfony 6.4');
        self::assertSelectorTextContains('main', 'TestController');
    }

    /**
     * @return void
     */
    public function testPostIsNotAllowed(): void
    {
        $client = static::createClient();
        $client->request('POST', '/test');
        self::assertResponseStatusCodeSame(405);
    }
}
