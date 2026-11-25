<?php

namespace Modules\Product\Models;

use Modules\Product\Models\Attribute;
use Modules\Product\Models\AttributeValue;
use Modules\Product\Models\Product;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ProductAttributeValues extends Pivot
{
    protected $table = 'attribute_product';
    protected $fillable = ['attribute_id', 'product_id', 'value_id'];

    public function attribute(){
        return $this->belongsTo(Attribute::class, 'attribute_id', 'id');
    }

    public function product(){
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function value(){
        return $this->belongsTo(AttributeValue::class, 'value_id', 'id');
    }
}