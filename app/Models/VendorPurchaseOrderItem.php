<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorPurchaseOrderItem extends Model
{
    protected $table = 'vendor_purchase_order_items';

    protected $fillable = [
        'purchase_order_id',
        'product_id',
        'quantity',
        'rate',
        'amount',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'rate'     => 'decimal:2',
        'amount'   => 'decimal:2',
    ];

    /* ================= RELATIONS ================= */

    public function purchaseOrder()
    {
        return $this->belongsTo(
            VendorPurchaseOrder::class,
            'purchase_order_id'
        );
    }

    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id');
    }
}