<?php

return [
    'clients'=>['fields'=>['name'=>['type'=>'text','required'=>true,'min'=>2,'max'=>100],'phone'=>['type'=>'phone','required'=>true,'unique'=>true,'max'=>16],'email'=>['type'=>'email','nullable'=>true,'default'=>null,'max'=>120]]],
    'cars'=>['fields'=>['client_id'=>['type'=>'ref','required'=>true,'ref'=>'clients'],'brand'=>['type'=>'text','required'=>true,'min'=>2,'max'=>40],'model'=>['type'=>'text','required'=>true,'min'=>1,'max'=>60],'plate'=>['type'=>'plate','required'=>true,'unique'=>true,'max'=>15],'year'=>['type'=>'int','required'=>true,'min'=>1950,'max'=>(int)date('Y')+1],'vin'=>['type'=>'vin','nullable'=>true,'default'=>null,'unique'=>true,'max'=>17]]],
    'services'=>['fields'=>['name'=>['type'=>'text','required'=>true,'min'=>3,'max'=>100],'description'=>['type'=>'text','default'=>'','max'=>1000],'price'=>['type'=>'money','required'=>true],'duration'=>['type'=>'int','required'=>true,'min'=>1,'max'=>1440]]],
    'repairs'=>['fields'=>['car_id'=>['type'=>'ref','required'=>true,'ref'=>'cars'],'service_id'=>['type'=>'ref','required'=>true,'ref'=>'services'],'repair_date'=>['type'=>'date','required'=>true],'status'=>['type'=>'enum','default'=>'new','choices'=>['new','working','done','cancelled'],'max'=>20],'price'=>['type'=>'money','required'=>true],'notes'=>['type'=>'text','default'=>'','max'=>1000]]],
    'parts'=>['fields'=>['name'=>['type'=>'text','required'=>true,'min'=>3,'max'=>100],'code'=>['type'=>'code','required'=>true,'unique'=>true,'max'=>40],'price'=>['type'=>'money','required'=>true],'stock'=>['type'=>'int','default'=>0,'min'=>0,'max'=>1000000]]],
    'repair_parts'=>['fields'=>['repair_id'=>['type'=>'ref','required'=>true,'ref'=>'repairs'],'part_id'=>['type'=>'ref','required'=>true,'ref'=>'parts'],'quantity'=>['type'=>'int','required'=>true,'min'=>1,'max'=>10000],'price'=>['type'=>'money','required'=>true]],'pair'=>['repair_id','part_id']],
];
