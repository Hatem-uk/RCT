<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Complex extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = ['floorcount', 'departmentcount', 'build_id'];

    protected $searchableFields = ['*'];

    public function build()
    {
        return $this->belongsTo(Build::class);
    }
}
