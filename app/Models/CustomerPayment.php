<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Customer;

class CustomerPayment extends Model
{
    protected $table = 'customer_payments';

    protected $fillable = [
        'customer_id',
	'admin_id',
        'amount_paid',
        'payment_date',
        'method',
        'detail'
    ];
public function customer()
{
    return $this->belongsTo(Customer::class, 'customer_id');
}

}


