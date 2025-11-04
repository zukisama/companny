<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Menu;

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
        View::composer('*', function ($view) {
            try {
                $mainMenu = optional(Menu::where('name','Main')->first())->items()->with('page')->get() ?? collect();
            } catch (\Throwable $e) {
                $mainMenu = collect();
            }
            $view->with('mainMenu', $mainMenu);
        });
    }
}
