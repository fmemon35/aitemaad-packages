<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ledger extends Model
{
    protected $fillable = [
        'customer_id','entry_date','entry_type','reference_type',
        'reference_id','debit','credit','balance_after'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}