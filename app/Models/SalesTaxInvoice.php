<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesTaxInvoice extends Model
{
    protected $fillable = [
        'st_number','gate_pass_id','date',
        'taxable_amount','tax_rate','tax_amount','total_amount'
    ];

    public function gatePass()
    {
        return $this->belongsTo(GatePass::class);
    }
}