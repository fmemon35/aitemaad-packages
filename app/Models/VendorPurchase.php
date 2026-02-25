<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorPurchase extends Model
{
    protected $table = 'vendor_purchases';

    protected $fillable = [
        'purchase_no',     // ✅ FIXED (DB column)
        'vendor_id',
        'purchase_date',
        'bill_no',         // ✅ DB me hai
        'subtotal',
        'tax_amount',
        'grand_total',
        'remarks',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'subtotal'      => 'decimal:2',
        'tax_amount'    => 'decimal:2',
        'grand_total'   => 'decimal:2',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
    public function items()
{
    return $this->hasMany(VendorPurchaseItem::class);
}
}
