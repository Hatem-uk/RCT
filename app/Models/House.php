<?php
// app/Models/House.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use App\Traits\HasActive;
use Illuminate\Database\Eloquent\Factories\HasFactory;
 use Spatie\Translatable\HasTranslations;
class House extends Model
{
    use HasFactory, HasTranslations, HasActive;

    protected $guarded = [];
    public $translatable = ['house_type', 'house_name','city_name','district_name', 'description'];


    protected $dates = ['status_updated_at'];

    // Automatically update status_updated_at when status changes
    public static function boot()
    {
        parent::boot();

        static::updating(function ($model) {
            if ($model->isDirty('status')) {
                $model->status_updated_at = Carbon::now();
            }
        });
    }

    public function user()
    {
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
