<?php

namespace Modules\Product\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Modules\Product\Models\Attribute;
use Modules\Product\Models\Product;
use Illuminate\Http\Request;

class FilterController extends Controller
{
    public function index()
    {
        // get all attributes with their values
        $attributes = Attribute::with('values:id,attribute_id,value')->get(['id', 'name']);

        return response()->json($attributes);
    }
}

