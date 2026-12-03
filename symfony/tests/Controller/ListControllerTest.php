<?php

namespace App\Tests\Controller;

use App\Tests\DbTestCase;

class ListControllerTest extends DbTestCase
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
        return json_decode($this->client->getResponse()->getContent(),true,512,JSON_THROW_ON_ERROR);
    }

    /**
     * @param string $table
     * @param array $query
     * @return string
     */
    private function url(string $table,array $query=[]): string
    {
        return '/api/'.str_replace('_','-',$table).($query?'?'.http_build_query($query):'');
    }

    /**
     * @return array
     */
    private function graph(): array
    {
        $rows=[];
        for($i=0;$i<3;$i++) {
            $save=function(string $table,array $data) use (&$rows) {
                $row=$this->send('POST',$this->url($table),$data,201)['data'];
                $rows[$table][]=$row;
                return $row['id'];
            };
            $client=$save('clients',['name'=>'Клієнт '.$i,'phone'=>'+38000000020'.$i,'email'=>$i?'client'.$i.'@example.test':null]);
            $car=$save('cars',['client_id'=>$client,'brand'=>['Ford','Mazda','Honda'][$i],'model'=>'Model'.$i,'plate'=>'LAB4-'.$i,'year'=>2020+$i,'vin'=>$i?'WVWZZZ1JZXW00000'.$i:null]);
            $service=$save('services',['name'=>'Робота '.$i,'description'=>'Опис %_! '.$i,'price'=>(string)(100+$i),'duration'=>30+$i]);
            $repair=$save('repairs',['car_id'=>$car,'service_id'=>$service,'repair_date'=>'2026-11-'.(20+$i),'status'=>['new','working','done'][$i],'price'=>(string)(100+$i),'notes'=>'Примітка '.$i]);
            $part=$save('parts',['name'=>'Деталь '.$i,'code'=>'L4-'.$i,'price'=>(string)(50+$i),'stock'=>5+$i]);
            $save('repair_parts',['repair_id'=>$repair,'part_id'=>$part,'quantity'=>2+$i,'price'=>(string)(50+$i)]);
        }
        return $rows;
    }

    /**
     * @return void
     */
    public function testFiltersForEveryStoredField(): void
    {
        $rows=$this->graph();
        $fields=require self::getContainer()->getParameter('kernel.project_dir').'/config/catalog.php';
        foreach($fields as $table=>$info) {
            $row=$rows[$table][0];$combined=[];
            foreach(['id'=>[]]+$info['fields'] as $key=>$rule) {
                $query=$row[$key]===null?[$key.'_null'=>1]:[$key=>$row[$key]];
                $body=$this->send('GET',$this->url($table,$query));
                self::assertSame([$row['id']],array_column($body['data'],'id'),$table.'.'.$key);
                self::assertSame(1,$body['meta']['total']);
                $combined+=$query;
            }
            self::assertSame([$row['id']],array_column($this->send('GET',$this->url($table,$combined))['data'],'id'));
        }
    }

    /**
     * @return void
     */
    public function testInclusiveRangesForAllNumericAndDateFields(): void
    {
        $rows=$this->graph();$fields=require self::getContainer()->getParameter('kernel.project_dir').'/config/catalog.php';
        foreach($fields as $table=>$info) {
            foreach(['id'=>['type'=>'ref']]+$info['fields'] as $key=>$rule) {
                if(!in_array($rule['type'],['int','ref','money','date'],true)) continue;
                $value=$rows[$table][1][$key];
                $body=$this->send('GET',$this->url($table,[$key.'_min'=>$value,$key.'_max'=>$value]));
                self::assertSame([$rows[$table][1]['id']],array_column($body['data'],'id'),$table.'.'.$key);
                $body=$this->send('GET',$this->url($table,[$key.'_min'=>$value]));
                self::assertSame(2,$body['meta']['total'],$table.'.'.$key);
                $body=$this->send('GET',$this->url($table,[$key.'_max'=>$value]));
                self::assertSame(2,$body['meta']['total'],$table.'.'.$key);
            }
        }
    }

    /**
     * @return void
     */
    public function testPaginationForEveryTable(): void
    {
        $rows=$this->graph();
        foreach($rows as $table=>$values) {
            $default=$this->send('GET',$this->url($table));
            self::assertSame(['page'=>1,'itemsPerPage'=>10,'total'=>3,'lastPage'=>1],$default['meta']);
            $first=$this->send('GET',$this->url($table,['itemsPerPage'=>2]));
            $second=$this->send('GET',$this->url($table,['itemsPerPage'=>2,'page'=>2]));
            self::assertSame(array_column(array_slice($values,0,2),'id'),array_column($first['data'],'id'));
            self::assertSame([$values[2]['id']],array_column($second['data'],'id'));
            self::assertSame(['page'=>2,'itemsPerPage'=>2,'total'=>3,'lastPage'=>2],$second['meta']);
            self::assertSame(3,$this->send('GET',$this->url($table,['itemsPerPage'=>1]))['meta']['lastPage']);
            $far=$this->send('GET',$this->url($table,['itemsPerPage'=>2,'page'=>999]));
            self::assertSame([],$far['data']);self::assertSame(3,$far['meta']['total']);
            $empty=$this->send('GET',$this->url($table,['id'=>2147483647]));
            self::assertSame([],$empty['data']);self::assertSame(0,$empty['meta']['total']);self::assertSame(1,$empty['meta']['lastPage']);
        }
        $body=$this->send('GET',$this->url('services',['name'=>'Робота','itemsPerPage'=>1,'page'=>2]));
        self::assertSame(3,$body['meta']['total']);self::assertSame($rows['services'][1]['id'],$body['data'][0]['id']);
        $body=$this->send('GET',$this->url('services',['name'=>'Робота 1','itemsPerPage'=>1]));
        self::assertSame(1,$body['meta']['total']);
    }

    /**
     * @return void
     */
    public function testNullableAndLiteralTextFilters(): void
    {
        $rows=$this->graph();
        self::assertCount(1,$this->send('GET',$this->url('clients',['email_null'=>1]))['data']);
        self::assertCount(2,$this->send('GET',$this->url('clients',['email_null'=>0]))['data']);
        self::assertCount(3,$this->send('GET',$this->url('clients',['name'=>'КЛІЄНТ']))['data']);
        self::assertCount(3,$this->send('GET',$this->url('services',['description'=>'%_!']))['data']);
        self::assertCount(0,$this->send('GET',$this->url('services',['name'=>'%']))['data']);
        self::assertCount(0,$this->send('GET',$this->url('services',['name'=>"' OR 1=1 --"]))['data']);
        self::assertSame(3,$this->send('GET',$this->url('clients',['name'=>'','email'=>'']))['meta']['total']);
        $body=$this->send('GET',$this->url('cars',['brand'=>'Ford','year'=>2021]));
        self::assertSame([],$body['data']);
    }

    /**
     * @return void
     */
    public function testInvalidListParameters(): void
    {
        foreach(['clients','cars','services','repairs','parts','repair_parts'] as $table) {
            foreach([['page'=>0],['page'=>-1],['page'=>'1.5'],['page'=>1000001],['itemsPerPage'=>0],['itemsPerPage'=>101],['itemsPerPage'=>'all'],['id'=>['1']],['id'=>'1 OR 1=1'],['unknown'=>'x'],['id'=>0],['id_null'=>1],['id_min'=>3,'id_max'=>1]] as $query) {
                self::assertNotEmpty($this->send('GET',$this->url($table,$query),null,422)['errors']);
            }
        }
        foreach([['services',['price'=>'1.234']],['services',['name_min'=>'a']],['clients',['email_null'=>2]],['clients',['phone'=>['x']]],['repairs',['repair_date'=>'2026-02-30']],['repairs',['status'=>'wrong']],['cars',['client_id'=>'abc']]] as [$table,$query]) {
            self::assertNotEmpty($this->send('GET',$this->url($table,$query),null,422)['errors']);
        }
    }
}
