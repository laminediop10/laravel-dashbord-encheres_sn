<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Bid;
use App\Models\Item;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }
 

    public function boot()
    {
    View::composer('layouts.sidebar', function ($view) {
        $user = auth()->user();

        $view->with([
            'totalBids' => $user ? $user->bids()->count() : 0,
            'totalItems' => Item::count(),
            'lastBid' => $user ? $user->bids()->latest()->first() : null,
        ]);
    });


}
}
