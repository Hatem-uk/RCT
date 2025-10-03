<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'opportunity_id', 'user_id', 'amount', 'currency', 'status',
        'transaction_id', 'description'
    ];

    // Relationship with Opportunity
    public function opportunity()
    {
        return $this->belongsTo(Opportunity::class);
    }

    // Relationship with User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
