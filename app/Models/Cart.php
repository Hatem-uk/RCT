<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cart extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function locationData()
{
    return $this->hasOne(LocationData::class);
}

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }
    
    public static function clearCartItems($userId)
{
    return self::where('user_id', $userId)->delete();
}


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
