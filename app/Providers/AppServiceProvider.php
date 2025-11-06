<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Module;



class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
   public function boot(): void
{
    // Agar user logged in hai tabhi modules fetch karo
    View::composer('admin.layout.sidebar', function ($view) {
        if (Auth::check()) {
            $modules = Module::orderBy('sort_order', 'asc')->get();
            $view->with('modules', $modules);
        } else {
            $view->with('modules', collect()); // empty collection if not logged in
        }
    });
}
}
