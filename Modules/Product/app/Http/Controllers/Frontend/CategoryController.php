<?php


namespace Modules\Product\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Modules\Product\Models\Category;
use Artesaos\SEOTools\Facades\SEOMeta;

class CategoryController extends Controller
{
    public function showProducts(Category $category)
    {
        // SEO Tools
        $this->seo()
            ->setTitle('دسته بندی ' . $category->name . ' | ' . config('app.persian_name'))
            ->setDescription($category->name . ' Category' . ' | ' . config('app.name') . ' Shopping Website\'s Category\'s Products Page');

        // $this->seo()
        // ->twitter()
        // ->setDescription('وبسایت قوی');

        SEOMeta::setKeywords($category->name . ' Category ' . ', دسته بندی ' . $category->name . ', خرید ' . $category->name . ', فروشگاه ' . ', ' . config('app.persian_name') . ' ,' . config('app.name'));

        return view('product::home.categories', compact('category'));
    }
}
