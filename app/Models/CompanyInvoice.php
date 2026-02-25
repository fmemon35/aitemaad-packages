<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyInvoice extends Model
{
    protected $fillable = [
        'ci_number',
        'type',
        'gate_pass_id',
        'date',
        'company_name',
        'purchase_order_no',
        'builty_no',
        'bill_due_date',
        'subtotal_amount',
        'tax_rate',
        'tax_amount',
        'grand_total',
    ];

    protected $casts = [
        'date'            => 'date',
        'bill_due_date'   => 'date',
        'subtotal_amount'=> 'decimal:2',
        'tax_rate'        => 'decimal:2',
        'tax_amount'      => 'decimal:2',
        'grand_total'     => 'decimal:2',
    ];

    public function gatePass()
    {
        return $this->belongsTo(GatePass::class);
    }
}