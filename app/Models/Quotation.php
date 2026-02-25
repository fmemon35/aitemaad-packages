<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quotation extends Model
{
    protected $fillable = [
        'quotation_number',
        'customer_id',
        'quotation_date',
        'sale_type',
        'subtotal_amount',
        'tax_rate',
        'tax_amount',
        'grand_total',
        'is_converted',
        'converted_at',
        'sale_id',
    ];

    protected $casts = [
        'quotation_date' => 'date',
        'subtotal_amount' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'grand_total' => 'decimal:2',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(QuotationItem::class);
    }

    public function sale()
    {
        return $this->belongsTo(SaleRecord::class, 'sale_id');
    }
}