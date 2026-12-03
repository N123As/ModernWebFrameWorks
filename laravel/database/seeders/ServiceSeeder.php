<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * @return void
     */
    public function run(): void
    {
        $items=[['Заміна оливи','Заміна моторної оливи та фільтра','800.00',45],
            ['Діагностика авто','Комп’ютерна діагностика систем автомобіля','500.00',30],
            ['Шиномонтаж','Заміна та балансування чотирьох коліс','1200.00',60]];
        foreach($items as [$name,$description,$price,$duration]) {
            Service::firstOrCreate(['name'=>$name],['description'=>$description,'price'=>$price,'duration'=>$duration]);
        }
    }
}
