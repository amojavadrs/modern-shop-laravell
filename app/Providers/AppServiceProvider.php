<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);

        View::composer('partials.header', function ($view) {
            $cartCount = 0;
            $partnerCartCount = 0;
            $totalCartCount = 0;
            
            try {
                // شمارش سبد اصلی
                if (Auth::check()) {
                    $user = Auth::user();
                    if ($user && $user->cart) {
                        $cartCount = $user->cart->items()->sum('quantity');
                    }
                } else {
                    $sessionId = Session::getId();
                    if ($sessionId) {
                        $cart = \App\Models\Cart::where('session_id', $sessionId)->first();
                        if ($cart) {
                            $cartCount = $cart->items()->sum('quantity');
                        }
                    }
                }
                
                // شمارش سبد همکار
                $partnerCart = json_decode(Session::get('partner_cart', '[]'), true);
                if (is_array($partnerCart)) {
                    foreach ($partnerCart as $item) {
                        $partnerCartCount += (int) ($item['quantity'] ?? 1);
                    }
                }
                
                $totalCartCount = $cartCount + $partnerCartCount;
            } catch (\Exception $e) {
                // خطا را نادیده بگیر
            }
            
            $view->with('cartCount', $cartCount);
            $view->with('partnerCartCount', $partnerCartCount);
            $view->with('totalCartCount', $totalCartCount);
        });
    }
}