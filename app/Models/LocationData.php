<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LocationData extends Model
{
    use HasFactory;

    protected $fillable = ['cart_id', 'city', 'district', 'shipping_method'];

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }
}
