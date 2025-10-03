<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LocationOrder extends Model
{
    use HasFactory;

    protected $fillable = ['city', 'district', 'product_order_id','phone'];

    public function productOrder()
    {
        return $this->belongsTo(ProductOrder::class, 'product_order_id');
    }
}
