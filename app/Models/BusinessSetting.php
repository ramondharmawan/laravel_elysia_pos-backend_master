<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessSetting extends Model
{
    //
    protected $fillable = [
        'business_id',
        'name',
        'charge_type',
        'type',
        'value',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function orderTaxes()
    {
        return $this->hasMany(OrderTax::class, 'tax_id');
    }

    public function orderDiscounts()
    {
        return $this->hasMany(OrderDiscount::class, 'discount_id');
    }
}
