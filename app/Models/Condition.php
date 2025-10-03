<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Translatable\HasTranslations;
use App\Traits\HasActive;

class Condition extends Model
{
    use HasFactory, HasTranslations, HasActive;
    protected $guarded = [];
     public $translatable = ['condition'];
}
