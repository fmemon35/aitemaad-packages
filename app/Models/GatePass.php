<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GatePass extends Model
{
    protected $fillable = [
        'gp_number',
        'type',
        'date',
        'delivery_time',
        'customer_id',
        'company_name',
        'builty_no',
        'purchase_order_no',
    ];

    /* ================= RELATIONS ================= */

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function saleRecord()
    {
        return $this->hasOne(SaleRecord::class, 'gp_number', 'gp_number');
    }

    public function items()
    {
        return $this->hasMany(GatePassItem::class, 'gate_pass_id');
    }

    public function companyInvoice()
    {
        return $this->hasOne(CompanyInvoice::class, 'gate_pass_id');
    }

    // ❌ OLD FLOW – keep only if legacy support needed
    // public function salesTaxInvoice()
    // {
    //     return $this->hasOne(SalesTaxInvoice::class, 'gate_pass_id');
    // }
}