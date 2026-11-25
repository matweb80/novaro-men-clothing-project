<?php

namespace Modules\Checkout\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Order\Models\Order;

class Payment extends Model
{
    protected $fillable=['resnumber','status'];

    public function order(){
        return $this->belongsTo(Order::class);
    }
}