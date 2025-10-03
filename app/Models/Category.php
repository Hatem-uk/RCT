<?php

namespace App\Models;

use App\Traits\HasActive;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Category extends Model
{
    use HasFactory, HasTranslations, HasActive;

    protected $guarded = [];
    public $translatable = ['name', 'description'];
public function subCategories()
{
    return $this->hasMany(SubCategory::class);
}


}
