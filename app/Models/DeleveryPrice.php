<?php

namespace App\Models;


use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasActive;
  use Spatie\Translatable\HasTranslations;
class DeleveryPrice extends Model
{
     use HasFactory, HasTranslations, HasActive;

    protected $guarded = [];
    public $translatable = ['name'];

}
