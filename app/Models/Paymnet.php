<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Paymnet extends Model
{
    use HasFactory;
    protected $guarded = [];

protected $table = 'paymnets';


    public function payable()
    {
        return $this->morphTo();
    }

}
