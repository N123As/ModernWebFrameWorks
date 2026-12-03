<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RepairPart extends Model
{
    public $timestamps=false;
    protected $fillable=['repair_id','part_id','quantity','price'];
    protected $casts=['repair_id'=>'integer','part_id'=>'integer','quantity'=>'integer','price'=>'decimal:2'];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function repair() { return $this->belongsTo(Repair::class); }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function part() { return $this->belongsTo(Part::class); }

    /**
     * @return array
     */
    public function toArray(): array
    {
        $data=$this->attributesToArray();
        $data['part_name']=$this->part?->name;
        $data['total']=number_format((float)$this->price*$this->quantity,2,'.','');
        return $data;
    }
}
