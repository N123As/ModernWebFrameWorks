<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    public $timestamps=false;
    protected $fillable=['name','phone','email'];
    protected $casts=[];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function cars() { return $this->hasMany(Car::class); }

    /**
     * @return array
     */
    public function toArray(): array
    {
        $data=$this->attributesToArray();
        return $data;
    }
}
