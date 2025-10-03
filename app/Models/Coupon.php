<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Spatie\Translatable\HasTranslations;

class Coupon extends Model
{
    use HasFactory, HasTranslations;

    protected $guarded = [];

    public $translatable = ['name'];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($coupon) {
            $coupon->code = self::generateUniqueCode();
        });
    }

    public static function generateUniqueCode(): string
    {
        do {
            $code = Str::upper(Str::random(8));
        } while (self::query()->where('code', $code)->exists());
        return $code;
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }
}
