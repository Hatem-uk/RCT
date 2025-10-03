<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use App\Traits\HasActive;

class Service extends Model
{
    use    HasFactory,HasTranslations,HasActive;
    protected $guarded = [];
     public $translatable = ['name','description'];

}
