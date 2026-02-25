<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table = 'customers';

    protected $fillable = [
        'name',
        'city',
        'area',
        'phone',
        'address',
        'opening_balance',
        'balance',
        'st_number',
        'ntn_number',
    ];
}