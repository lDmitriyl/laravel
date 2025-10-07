<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Work;
use App\Repositories\CartRepository;
use App\Repositories\Interfaces\CartRepositoryInterface;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(CartRepositoryInterface::class, CartRepository::class);

        $this->menuLoad();
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::defaultView('vendor.pagination.bootstrap-4');

        Blade::if('admin', function (){
            return Auth::check() && Auth::user()->isAdmin();
        });
    }

    public function menuLoad(){
        View::composer('layouts/main', function ($view){
            $view->with('categories', Category::with('children')->where('parent_id', 0)->get());
            $view->with('services', Work::all());

        });
    }
}
