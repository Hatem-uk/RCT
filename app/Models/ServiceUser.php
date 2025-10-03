<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceUser extends Model
{
    use HasFactory;

    // Specify which fields are mass-assignable
    protected $fillable = ['user_id', 'service', 'space', 'identity', 'cardNumber', 'image1', 'image2', 'city', 'street', 'location', 'country', 'status',];

    // Define relationships

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

}
