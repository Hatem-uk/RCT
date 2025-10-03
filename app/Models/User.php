<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasRoles, Notifiable, HasFactory, HasApiTokens, Searchable;

    protected $fillable = ['name', 'image', 'email', 'phone', 'password', 'fcm_token','notification_count', 'phone_verified_at'];

    protected $searchableFields = ['*'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['email_verified_at' => 'datetime',];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function opportunities()
    {
        return $this->belongsToMany(Opportunity::class)->withPivot('opportunity_count')  // Ensure you're fetching the pivot data
        ->withTimestamps();
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super-admin');
    }
//     public function paymentTransactions()
// {
//     return $this->hasManyThrough(PaymentTransaction::class, Opportunity::class, 'user_id', 'opportunity_id');
// }
    public function paymentTransactions()
    {
        return $this->hasMany(PaymentTransaction::class);
    }

    public function operUserDetail()
    {
        return $this->hasOne(OperUserDetail::class);
    }

    public function cart(): HasOne
    {
        return $this->hasOne(Cart::class);
    }

    public function productOrders(): HasMany
    {
        return $this->hasMany(ProductOrder::class);
    }

    public function productOrderItems(): HasMany
    {
        return $this->hasMany(ProductOrderItem::class);
    }

}
