<?php

namespace App\Models;
// app/Models/DesignAndSketch.php

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DesignAndSketch extends Model
{
    use HasFactory;
    protected $table ='design_and_sketches';

    protected $fillable = ['design_id','type', 'description', 'orderNumber', 'status', 'user_id'];
 
}
