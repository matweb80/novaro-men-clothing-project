<?php

namespace Modules\Order\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Modules\Checkout\Models\Address;
use Modules\Checkout\Models\Payment;
use Modules\Product\Models\Product;

class Order extends Model
{
    protected $fillable = [
        'address_id',
        'status',
        'price',
        'shipping_price',
        'tracking_serial',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class)
            ->withPivot(['quantity']);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function address()
    {
        return $this->belongsTo(Address::class);
    }
}
