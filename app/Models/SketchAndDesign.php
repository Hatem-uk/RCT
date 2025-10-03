<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SketchAndDesign extends Model
{
    use HasFactory;
    protected $fillable = ['sketch_id','type', 'description', 'orderNumber', 'status', 'user_id'];

   
}
