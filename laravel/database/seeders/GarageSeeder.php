<?php

namespace Database\Seeders;

use App\Models\{Client,Car,Service,Repair,Part,RepairPart};
use Illuminate\Database\Seeder;

class GarageSeeder extends Seeder
{
    /**
     * @return void
     */
    public function run(): void
    {
        $this->call(ServiceSeeder::class);
        $client=Client::firstOrCreate(['phone'=>'+380000000001'],['name'=>'Тестовий клієнт','email'=>'client@example.test']);
        $car=Car::firstOrCreate(['plate'=>'АА1234КВ'],['client_id'=>$client->id,'brand'=>'Skoda','model'=>'Octavia','year'=>2018,'vin'=>null]);
        $service=Service::where('name','Заміна оливи')->firstOrFail();
        $part=Part::firstOrCreate(['code'=>'FILTER-001'],['name'=>'Масляний фільтр','price'=>'150.00','stock'=>10]);
        $repair=Repair::firstOrCreate(['car_id'=>$car->id,'service_id'=>$service->id],['repair_date'=>date('Y-m-d'),'status'=>'new','price'=>'800.00','notes'=>'Навчальний приклад']);
        RepairPart::firstOrCreate(['repair_id'=>$repair->id,'part_id'=>$part->id],['quantity'=>1,'price'=>'150.00']);
    }
}
