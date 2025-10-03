<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasActive;
  use Spatie\Translatable\HasTranslations;
class Design extends Model
{
     use Searchable;
    use HasFactory, HasTranslations, HasActive;

    protected $guarded = [];
    public $translatable = ['name',  'description'];


    protected $searchableFields = ['*'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
       // app/Models/Design.php
public function designAndSketches()
{
    return $this->hasMany(DesignAndSketch::class);
}

}
