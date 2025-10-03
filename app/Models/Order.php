<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;
    use Searchable;

    protected $guarded = [];

    protected $searchableFields = ['*'];

    public function areaspace()
    {
        return $this->belongsTo(Areaspace::class);
    }

    public function build()
    {
        return $this->belongsTo(Build::class);
    }

    public function design()
    {
        return $this->belongsTo(Design::class);
    }

    public function serviceUser(): BelongsTo
    {
        return $this->belongsTo(ServiceUser::class, 'service_user_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sketch()
    {
        return $this->belongsTo(Sketch::class);
    }

    public function preferable()
    {
        return $this->belongsTo(Preferable::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function receipt()
    {
        return $this->belongsTo(Receipt::class);
    }

    public function buildtype()
    {
        return $this->belongsTo(Buildtype::class);
    }

    public function files()
    {
        return $this->morphMany(File::class, 'fileable');
    }


    public function admin_files()
    {
        return $this->morphMany(File::class, 'fileable')->where('file_type', 'admin');
    }

    public function user_files()
    {
        return $this->morphMany(File::class, 'fileable')->where('file_type', 'user');
    }

    public function partialPays()
    {
        return $this->morphMany(PartialPay::class, 'payable');
    }

    public function payments()
    {
        return $this->morphMany(Paymnet::class, 'payable');
    }

    public function Opportunity(): BelongsTo
    {
        return $this->belongsTo(Opportunity::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withDefault('');
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class)->withDefault(['name' => 'NONE']);
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class)->withDefault('');
    }

    public function service_user(): BelongsTo
    {
        return $this->belongsTo(ServiceUser::class, 'service_user_id', 'id');
    }
}
