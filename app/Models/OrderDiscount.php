<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderDiscount extends Model
{
    //
    protected $fillable = [
        'order_id',
        'discount_id',
        'name',
        'type',
        'value',
        'amount',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function discount()
    {
        return $this->belongsTo(BusinessSetting::class, 'discount_id');
    }
}
