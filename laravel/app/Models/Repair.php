<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Repair extends Model
{
    public $timestamps=false;
    protected $fillable=['car_id','service_id','repair_date','status','price','notes'];
    protected $casts=['car_id'=>'integer','service_id'=>'integer','repair_date'=>'date:Y-m-d','price'=>'decimal:2'];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function car() { return $this->belongsTo(Car::class); }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function service() { return $this->belongsTo(Service::class); }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function positions() { return $this->hasMany(RepairPart::class); }

    /**
     * @return array
     */
    public function toArray(): array
    {
        $data=$this->attributesToArray();
        $data['car_plate']=$this->car?->plate;
        $data['service_name']=$this->service?->name;
        return $data;
    }
}
