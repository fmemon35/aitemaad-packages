<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Serial extends Model
{
    protected $fillable = ['type','last_number'];

    public static function nextNumber($type, $prefix = '')
    {
        $serial = Serial::firstOrCreate(['type' => $type]);

        $serial->last_number += 1;
        $serial->save();

        return $prefix . str_pad($serial->last_number, 6, '0', STR_PAD_LEFT);
    }

    public static function nextSimple($type)
    {
        $serial = Serial::firstOrCreate(['type' => $type]);

        $serial->last_number += 1;
        $serial->save();

        return $serial->last_number;
    }
}