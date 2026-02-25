<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorPurchaseItem extends Model
{
    protected $fillable = [
        'vendor_purchase_id',
        'product_id',
        'quantity',
        'rate',
        'amount',
    ];

    public function product()
    {
        return $this->belongsTo(Products::class);
    }
}