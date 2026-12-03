<?php

namespace App\Tests\Controller;

use App\Entity\Service;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class ServiceControllerTest extends WebTestCase
{
    private KernelBrowser $client;

    /**
     * @return void
     */
    protected function setUp(): void
    {
        $this->client=static::createClient();
        $em=static::getContainer()->get(EntityManagerInterface::class);
        $params=$em->getConnection()->getParams();
        if(self::$kernel->getEnvironment()!='test' || !str_ends_with(str_replace('\\','/',$params['path']??''),'/test.db')) {
            throw new \RuntimeException('CRUD tests require the separate test.db database');
        }
        $meta=[$em->getClassMetadata(Service::class)];
        $schema=new SchemaTool($em);
        $schema->dropSchema($meta);
        $schema->createSchema($meta);
    }

    /**
     * @return array
     */
    private function data(): array
    {
        return ['name'=>'Заміна колодок','description'=>'Передні гальмівні колодки','price'=>'950.00','duration'=>60];
    }

    /**
     * @return int
     */
    private function add(): int
    {
        $this->client->jsonRequest('POST','/api/services',$this->data());
        self::assertResponseStatusCodeSame(201);
        return json_decode($this->client->getResponse()->getContent(),true)['data']['id'];
    }

    /**
     * @return void
     */
    public function testCrudCycle(): void
    {
        $id=$this->add();
        $this->client->request('GET','/api/services');
        self::assertResponseIsSuccessful();
        self::assertCount(1,json_decode($this->client->getResponse()->getContent(),true)['data']);
        $this->client->request('GET','/api/services/'.$id);
        self::assertResponseIsSuccessful();
        self::assertSame('950.00',json_decode($this->client->getResponse()->getContent(),true)['data']['price']);
        $data=$this->data();$data['price']='1100.50';$data['duration']=75;
        $this->client->jsonRequest('PUT','/api/services/'.$id,$data);
        self::assertResponseIsSuccessful();
        $this->client->request('GET','/api/services/'.$id);
        self::assertSame('1100.50',json_decode($this->client->getResponse()->getContent(),true)['data']['price']);
        $this->client->request('DELETE','/api/services/'.$id);
        self::assertResponseStatusCodeSame(204);
        self::assertSame('',$this->client->getResponse()->getContent());
        $this->client->request('GET','/api/services/'.$id);
        self::assertResponseStatusCodeSame(404);
    }

    /**
     * @return void
     */
    public function testInvalidDataIsNotSaved(): void
    {
        $this->client->jsonRequest('POST','/api/services',['name'=>'x','price'=>-10,'duration'=>0]);
        self::assertResponseStatusCodeSame(422);
        $errors=json_decode($this->client->getResponse()->getContent(),true)['errors'];
        foreach(['name','price','duration'] as $key) self::assertArrayHasKey($key,$errors);
        $this->client->request('GET','/api/services');
        self::assertSame([],json_decode($this->client->getResponse()->getContent(),true)['data']);
    }

    /**
     * @return void
     */
    public function testPatchKeepsOtherFieldsAndPutRequiresThem(): void
    {
        $id=$this->add();
        $this->client->jsonRequest('PATCH','/api/services/'.$id,['price'=>'1000.25']);
        self::assertResponseIsSuccessful();
        $this->client->request('GET','/api/services/'.$id);
        $data=json_decode($this->client->getResponse()->getContent(),true)['data'];
        self::assertSame('Заміна колодок',$data['name']);
        self::assertSame('1000.25',$data['price']);
        $this->client->jsonRequest('PUT','/api/services/'.$id,['price'=>'2.00']);
        self::assertResponseStatusCodeSame(422);
    }

    /**
     * @return void
     */
    public function testBadJsonAndArrayBody(): void
    {
        $this->client->request('POST','/api/services',[],[],['CONTENT_TYPE'=>'application/json'],'{bad');
        self::assertResponseStatusCodeSame(400);
        $this->client->request('POST','/api/services',[],[],['CONTENT_TYPE'=>'application/json'],'[]');
        self::assertResponseStatusCodeSame(400);
    }

    /**
     * @return void
     */
    public function testMissingService(): void
    {
        foreach(['GET','PUT','PATCH','DELETE'] as $method) {
            $this->client->jsonRequest($method,'/api/services/999999',$this->data());
            self::assertResponseStatusCodeSame(404);
        }
    }

    /**
     * @return void
     */
    public function testUnknownFieldAndTooPrecisePrice(): void
    {
        $data=$this->data();$data['prcie']='900.00';$data['price']='10.555';
        $this->client->jsonRequest('POST','/api/services',$data);
        self::assertResponseStatusCodeSame(422);
        $errors=json_decode($this->client->getResponse()->getContent(),true)['errors'];
        self::assertArrayHasKey('prcie',$errors);
        self::assertArrayHasKey('price',$errors);
    }
}
