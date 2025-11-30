<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesSummary extends Model
{
    protected $fillable = [
        'business_id',
        'date',
        'total_sales',
        'total_tax',
        'total_discount',
        'total_profit',
        'total_quantity',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }
}
