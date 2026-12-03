<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    public $timestamps=false;
    protected $fillable=['name','description','price','duration'];
    protected $casts=['price'=>'decimal:2','duration'=>'integer'];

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
        return $data;
    }
}
