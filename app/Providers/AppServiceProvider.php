<?php

namespace App\Providers;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('components.navbar', function ($view) {
            $cart = Session::get('cart', []);
            $cartCount = is_array($cart) ? array_sum(array_map('intval', $cart)) : 0;

            $view->with('cartCount', $cartCount);
        });
    }
}