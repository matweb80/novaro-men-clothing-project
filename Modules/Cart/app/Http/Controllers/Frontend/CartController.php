<?php

namespace Modules\Cart\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Artesaos\SEOTools\Facades\SEOMeta;

class CartController extends Controller
{
    public function cart()
    {
        // SEO Tools
        $this->seo()
            ->setTitle('سبد خرید' . ' | ' . config('app.persian_name'))
            ->setDescription(config('app.name') . ' Shopping Website\'s Cart Page');

        SEOMeta::setKeywords('Cart Page ,' . ' Cart ,' . ' خرید ' . ', صفحه سبد خرید ' . ', سبد خرید , ' . config('app.name') . ' , ' . config('app.persian_name'));

        return view('cart::frontend.cart');
    }
}
