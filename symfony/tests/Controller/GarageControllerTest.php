<?php

namespace App\Tests\Controller;

use Doctrine\ORM\EntityManagerInterface;

class GarageControllerTest extends \App\Tests\DbTestCase
{
    /**
     * @param string $method
     * @param string $url
     * @param array|null $data
     * @param int $code
     * @return array
     */
    private function send(string $method,string $url,?array $data=null,int $code=200): array
    {
        $this->client->jsonRequest($method,$url,$data??[]);
        self::assertResponseStatusCodeSame($code);
        $text=$this->client->getResponse()->getContent();
        if($code==204) self::assertSame('',$text);
        return $text?(json_decode($text,true)??[]):[];
    }

    /**
     * @param string $table
     * @return string
     */
    private function url(string $table): string { return '/api/'.str_replace('_','-',$table); }

    /**
     * @return array
     */
    private function graph(): array
    {
        $rows=[];
        $save=function(string $table,array $data) use (&$rows) {
            $body=$this->send('POST',$this->url($table),$data,201);
            $rows[$table]=['id'=>$body['data']['id'],'data'=>$data];
            return $rows[$table]['id'];
        };
        $client=$save('clients',['name'=>'Клієнт тесту','phone'=>'+380000000099','email'=>null]);
        $car=$save('cars',['client_id'=>$client,'brand'=>'Ford','model'=>'Focus','plate'=>'TEST123','year'=>2020,'vin'=>null]);
        $service=$save('services',['name'=>'Діагностика','description'=>'Перевірка авто','price'=>'500.00','duration'=>30]);
        $repair=$save('repairs',['car_id'=>$car,'service_id'=>$service,'repair_date'=>'2026-11-18','status'=>'new','price'=>'500.00','notes'=>'Перевірка зв’язків']);
        $part=$save('parts',['name'=>'Фільтр тесту','code'=>'TEST-FILTER','price'=>'150.00','stock'=>10]);
        $save('repair_parts',['repair_id'=>$repair,'part_id'=>$part,'quantity'=>1,'price'=>'150.00']);
        return $rows;
    }

    /**
     * @return void
     */
    public function testCrudForAllSixTables(): void
    {
        $rows=$this->graph();
        $changes=['clients'=>['name'=>'Оновлений клієнт'],'cars'=>['model'=>'Focus 2'],'services'=>['price'=>'600.50'],'repairs'=>['status'=>'working'],'parts'=>['stock'=>8],'repair_parts'=>['quantity'=>2]];
        foreach($rows as $table=>$row) {
            $list=$this->send('GET',$this->url($table));
            self::assertCount(1,$list['data']);
            $item=$this->send('GET',$this->url($table).'/'.$row['id']);
            self::assertSame($row['id'],$item['data']['id']);
            $data=array_replace($row['data'],$changes[$table]);
            $this->send('PUT',$this->url($table).'/'.$row['id'],$data);
            $item=$this->send('GET',$this->url($table).'/'.$row['id']);
            foreach($changes[$table] as $key=>$value) self::assertSame($value,$item['data'][$key]);
        }
        foreach(['clients','cars','services','parts','repairs'] as $table) $this->send('DELETE',$this->url($table).'/'.$rows[$table]['id'],null,409);
        foreach(['repair_parts','repairs','cars','parts','clients','services'] as $table) {
            $this->send('DELETE',$this->url($table).'/'.$rows[$table]['id'],null,204);
            $this->send('GET',$this->url($table).'/'.$rows[$table]['id'],null,404);
        }
    }

    /**
     * @return void
     */
    public function testInvalidFieldsAndMissingLinks(): void
    {
        $cases=[
            'clients'=>['name'=>'x','phone'=>'bad','email'=>'bad'],
            'cars'=>['client_id'=>999999,'brand'=>'Ford','model'=>'Focus','plate'=>'TEST123','year'=>1600,'vin'=>'bad'],
            'services'=>['name'=>'x','price'=>'10.555','duration'=>0],
            'repairs'=>['car_id'=>999999,'service_id'=>999999,'repair_date'=>'2026-02-30','price'=>'-1','status'=>'bad'],
            'parts'=>['name'=>'x','code'=>'*','price'=>false,'stock'=>-1],
            'repair_parts'=>['repair_id'=>999999,'part_id'=>999999,'quantity'=>0,'price'=>'150.00'],
        ];
        foreach($cases as $table=>$data) {
            $body=$this->send('POST',$this->url($table),$data,422);
            self::assertNotEmpty($body['errors']);
            self::assertSame([],$this->send('GET',$this->url($table))['data']);
        }
    }

    /**
     * @return void
     */
    public function testUniqueValuesAndUniqueRepairPart(): void
    {
        $rows=$this->graph();
        foreach(['clients','cars','parts','repair_parts'] as $table) $this->send('POST',$this->url($table),$rows[$table]['data'],422);
        $this->send('PATCH',$this->url('clients').'/'.$rows['clients']['id'],['phone'=>$rows['clients']['data']['phone']]);
        $car=$rows['cars']['data'];$car['plate']='TEST456';
        $new=$this->send('POST',$this->url('cars'),$car,201)['data'];
        $this->send('PATCH',$this->url('cars').'/'.$rows['cars']['id'],['vin'=>'WVWZZZ1JZXW000001']);
        $this->send('PATCH',$this->url('cars').'/'.$new['id'],['vin'=>'WVWZZZ1JZXW000001'],422);
    }

    /**
     * @return void
     */
    public function testPatchPreservesRelationships(): void
    {
        $rows=$this->graph();$id=$rows['repairs']['id'];
        $body=$this->send('PATCH','/api/repairs/'.$id,['status'=>'done']);
        self::assertSame($rows['cars']['id'],$body['data']['car_id']);
        self::assertSame($rows['services']['id'],$body['data']['service_id']);
        self::assertSame('done',$body['data']['status']);
        self::assertSame('TEST123',$body['data']['car_plate']);
        $body=$this->send('PATCH','/api/repair-parts/'.$rows['repair_parts']['id'],['quantity'=>3]);
        self::assertSame('450.00',$body['data']['total']);
        $this->send('PUT','/api/repairs/'.$id,['status'=>'working'],422);
        $this->send('PATCH','/api/repairs/'.$id,['car_id'=>999999],422);
        self::assertSame($rows['cars']['id'],$this->send('GET','/api/repairs/'.$id)['data']['car_id']);
    }

    /**
     * @return void
     */
    public function testMissingRowsAndUnknownFields(): void
    {
        foreach(['clients','cars','services','repairs','parts','repair_parts'] as $table) {
            $url=$this->url($table);
            foreach(['GET','PATCH','DELETE'] as $method) $this->send($method,$url.'/999999',['name'=>'Missing'],404);
            $this->send('GET',$url.'/abc',null,404);
            $this->send('POST',$url,['unknown'=>'value'],422);
        }
    }

    /**
     * @return void
     */
    public function testMySqlTablesAndForeignKeys(): void
    {
        $db=static::getContainer()->get(EntityManagerInterface::class)->getConnection();
        self::assertStringEndsWith('_test',$db->getDatabase());
        self::assertStringContainsString('MySQL',get_class($db->getDatabasePlatform()));
        $names=['clients','cars','services','repairs','parts','repair_parts'];
        foreach($names as $name) self::assertTrue($db->createSchemaManager()->tablesExist([$name]));
        $count=(int)$db->fetchOne("SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS WHERE CONSTRAINT_SCHEMA=DATABASE() AND CONSTRAINT_TYPE='FOREIGN KEY'");
        self::assertSame(5,$count);
    }
}
