<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recovery extends Model
{
    protected $fillable = [
        'customer_id','date','amount','payment_mode','notes'
    ];
}