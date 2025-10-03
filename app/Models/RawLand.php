<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RawLand extends Model
{
    use HasFactory;
    protected $fillable = [
        'identity',
        'identity_number',
        'client_birth',
        'electronic_instrument',
        'city_name',
        'district_name',
        'price',
        'location',
        'status',
        'user_id'
    ];


    public function files()
    {
        return $this->morphMany(File::class, 'fileable');
    }


    public function admin_files()
    {
        return $this->morphMany(File::class, 'fileable')->where('file_type', 'admin');
    }
    public function user_files()
    {
        return $this->morphMany(File::class, 'fileable')->where('file_type', 'user');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
