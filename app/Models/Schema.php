<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schema extends Model
{
    use HasFactory;

    protected $fillable = [
        'identity',
        'identity_number',
        'client_birth',
        'electronic_instrument',
        'schema',
        'city_name',
        'district_name',
        'price',
        'location',
        'status',
    ];

    

    public function user(){

        return $this->belongsTo(User::class);
    }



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
  
}
