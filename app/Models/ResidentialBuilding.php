<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResidentialBuilding extends Model
{
    use HasFactory;
    protected $fillable = [
        'first_percentage',
        'second_percentage',
        'last_percentage',
        // Add other fields here as necessary
    ];

}
