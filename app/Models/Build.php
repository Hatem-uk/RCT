<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasActive;
  use Spatie\Translatable\HasTranslations;
class Build extends Model
{
    use Searchable;
    use HasFactory, HasTranslations, HasActive;

    protected $guarded = [];
    public $translatable = ['name' ];



    protected $searchableFields = ['*'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function complexes()
    {
        return $this->hasMany(Complex::class);
    }

    public function floors()
    {
        return $this->hasMany(Floor::class);
    }
}
