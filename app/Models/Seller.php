<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Translatable\HasTranslations;

class Seller extends Authenticatable
{
    use HasFactory, HasTranslations;

    public $translatable = ['name', 'neighborhood'];
    protected $guarded = ['category_id'];
    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['email_verified_at' => 'datetime',];

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'category_sellers')->withTimestamps();
    }

    public function subCategory(): BelongsTo
    {
        return $this->belongsTo(SubCategory::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function productOrderItems(): HasMany
    {
        return $this->hasMany(ProductOrderItem::class);
    }

    public function productOrders(): HasMany
    {
        return $this->hasMany(ProductOrder::class);
    }

    public function coupons(): HasMany
    {
        return $this->hasMany(Coupon::class);
    }

}
