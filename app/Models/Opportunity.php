<?php

namespace App\Models;

use App\Traits\HasActive;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Translatable\HasTranslations;

class Opportunity extends Model
{
    use HasFactory, HasTranslations, HasActive;

    public $translatable = ['name', 'description', 'location'];
    protected $guarded = [];

    public function payments()
    {
        return $this->hasMany(Paymnet::class);
    }

    public function paymentTransactions()
    {
        return $this->hasMany(PaymentTransaction::class);
    }


    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
