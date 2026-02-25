<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleRecordItem extends Model
{
    protected $table = 'sale_record_items';

    protected $fillable = [
        'sale_record_id',
        'product_id',
        'quantity_pcs',
        'rate',
        'amount',
        'description',
    ];

    /* ================= RELATIONS ================= */

    public function saleRecord()
    {
        return $this->belongsTo(SaleRecord::class, 'sale_record_id');
    }

    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id');
    }
}