<?php

namespace App\Models;

 use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Translatable\HasTranslations;
use App\Traits\HasActive;
class Terms extends Model
{
    use HasFactory, HasTranslations, HasActive;

    protected $guarded = [];
     public $translatable = ['terms'];
}
