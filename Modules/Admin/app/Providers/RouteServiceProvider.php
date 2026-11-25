<?php

namespace Modules\Admin\App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    protected string $name = 'Admin';

    /**
     * Called before routes are registered.
     *
     * Register any model bindings or pattern based filters.
     */
    public function boot(): void
    {
        parent::boot();
    }

    /**
     * Define the routes for the application.
     */
    public function map(): void
    {
        Route::middleware(['web', 'auth', 'auth.admin'])
            ->prefix('admin')
            ->name('admin.')
            ->group(module_path($this->name, 'routes/admin.php'));
    }
}
