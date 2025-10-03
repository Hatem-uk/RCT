<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GoodList extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'item_type', 'item_id'];

    // Relationship to the User model
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
