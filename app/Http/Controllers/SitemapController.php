<?php

namespace App\Http\Controllers;

use Modules\Product\Models\Category;
use Modules\Product\Models\Tag;
use Illuminate\Http\Request;

class SitemapController extends Controller
{
    public function index()
    {
        $categories = Category::select('slug', 'updated_at')->get();
        $tags = Tag::select('slug', 'updated_at')->get();
        return response()->view('sitemap', compact('categories', 'tags'))
            ->header('Content-Type', 'text/xml');
    }
}
