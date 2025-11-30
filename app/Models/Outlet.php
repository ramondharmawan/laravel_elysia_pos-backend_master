<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Outlet extends Model
{
    protected $fillable = ['name', 'business_id', 'address', 'phone', 'description'];

    /**
     * Get the business that owns the outlet.
     */
    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function products()
    {
        return $this->hasManyThrough(Product::class, Stock::class, 'outlet_id', 'id', 'id', 'product_id');
    }

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function printers()
    {
        return $this->hasMany(Printer::class);
    }
}
