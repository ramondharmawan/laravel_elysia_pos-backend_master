<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Business extends Model
{
    protected $fillable = [
        'name',
        'owner_id',
        'status',
        'activated_at',
        'expired_at'
    ];

    /**
     * Get the user that owns the business.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Get the outlets for the business.
     */
    public function outlets()
    {
        return $this->hasMany(Outlet::class);
    }

    /**
     * Get the users for the business.
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get the products for the business.
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Get the categories for the business.
     */
    public function categories()
    {
        return $this->hasMany(Category::class);
    }

    /**
     * Get the business settings for the business.
     */
    public function businessSettings()
    {
        return $this->hasMany(BusinessSetting::class);
    }

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'activated_at' => 'datetime',
            'expired_at' => 'datetime',
        ];
    }
}
