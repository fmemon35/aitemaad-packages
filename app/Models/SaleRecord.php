<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleRecord extends Model
{
    protected $table = 'sale_records';

    protected $fillable = [
        'gp_number',
        'ci_number',
        'sale_type',
        'date',
        'delivery_time',
        'customer_id',
        'company_name',
        'builty_no',
        'purchase_order_no',
        'bill_due_date',

        'total_pcs',
        'subtotal_amount',
        'tax_rate',
        'tax_amount',
        'grand_total',
    ];

    protected $casts = [
        'date'            => 'date',
        'bill_due_date'   => 'date',
        'delivery_time'   => 'datetime:H:i',

        'total_pcs'       => 'integer',
        'subtotal_amount' => 'decimal:2',
        'tax_rate'        => 'decimal:2',
        'tax_amount'      => 'decimal:2',
        'grand_total'     => 'decimal:2',
    ];

    /* ================= RELATIONS ================= */

    public function items()
    {
        return $this->hasMany(SaleRecordItem::class, 'sale_record_id');
    }

    public function gatePass()
    {
        return $this->hasOne(GatePass::class, 'gp_number', 'gp_number');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}