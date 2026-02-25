<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'address',
        'opening_balance',
        'sales_tax_no',
        'ntn_no',
    ];

    /* ================= RELATIONS ================= */

    public function purchases()
    {
        return $this->hasMany(VendorPurchase::class);
    }

    public function payments()
    {
        return $this->hasMany(VendorPayment::class);
    }

    public function purchaseOrders()
    {
        return $this->hasMany(VendorPurchaseOrder::class);
    }
}