<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorPurchaseOrder extends Model
{
    protected $table = 'vendor_purchase_orders';

    protected $fillable = [
        'po_number',
        'vendor_id',
        'sale_type',
        'po_date',
        'delivery_date',
        'payment_terms',
        'subtotal',
        'tax_rate',
        'tax_amount',
        'grand_total',
        'remarks',
    ];

    protected $casts = [
        'po_date'         => 'date',
        'delivery_date'   => 'date',
        'subtotal' => 'decimal:2',
        'tax_rate'        => 'decimal:2',
        'tax_amount'      => 'decimal:2',
        'grand_total'     => 'decimal:2',
    ];

    /* ================= RELATIONS ================= */

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function items()
    {
        return $this->hasMany(VendorPurchaseOrderItem::class, 'purchase_order_id');
    }
}