<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    public $timestamps=false;
    protected $fillable=['client_id','brand','model','plate','year','vin'];
    protected $casts=['client_id'=>'integer','year'=>'integer'];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function client() { return $this->belongsTo(Client::class); }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function repairs() { return $this->hasMany(Repair::class); }

    /**
     * @return array
     */
    public function toArray(): array
    {
        $data=$this->attributesToArray();
        $data['client_name']=$this->client?->name;
        return $data;
    }
}
