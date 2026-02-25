<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GatePassItem extends Model
{
    protected $fillable = [
    'gate_pass_id',
    'product_id',
    'quantity_pcs',
    'rate',
    'amount',
];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}