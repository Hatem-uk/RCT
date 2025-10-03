<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasActive;
  use Spatie\Translatable\HasTranslations;
class AppData extends Model
{
     use Searchable;
    use HasFactory, HasTranslations, HasActive;

    protected $guarded = [];
    public $translatable = ['name',  'terms'];


    protected $searchableFields = ['*'];

    protected $table = 'app_data';
}
