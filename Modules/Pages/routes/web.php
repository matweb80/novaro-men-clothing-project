<?php

use Illuminate\Support\Facades\Route;
use Modules\Pages\Http\Controllers\AboutUsController;
use Modules\Pages\Http\Controllers\PrivacyController;
use Modules\Pages\Http\Controllers\ShippingReturnsController;
use Modules\Pages\Http\Controllers\SitemapController;
use Modules\Pages\Http\Controllers\TermsController;

Route::get('/sitemap.xml', [SitemapController::class, 'index']);

Route::get('/about-us', [AboutUsController::class, 'index'])->name('about.us');
Route::get('/shipping-returns', [ShippingReturnsController::class, 'index'])->name('shipping.returns');
Route::get('/privacy-policy', [PrivacyController::class, 'index'])->name('privacy.policy');
Route::get('/terms', [TermsController::class, 'index'])->name('terms');
