<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Part extends Model
{
    public $timestamps=false;
    protected $fillable=['name','code','price','stock'];
    protected $casts=['price'=>'decimal:2','stock'=>'integer'];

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
        return $data;
    }
}
