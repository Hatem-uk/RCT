<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentTransaction extends Model
{
    use HasFactory;

    // Define table name if it differs from the default 'payment_transactions'
    protected $table = 'payments_transactions';

    // Define the fillable properties for mass assignment
    protected $fillable = ['user_id', 'opportunity_id', 'order_id', 'opportunity_Count', 'amount', 'status', 'payment_method', 'payment_info', 'paid_at'];


    // Define relationships (if any), for example, if an opportunity has many transactions
    public function opportunity()
    {
        return $this->belongsTo(Opportunity::class);
    }

    public function operUserDetail()
    {
        return $this->hasOne(OperUserDetail::class, 'user_id', 'user_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
