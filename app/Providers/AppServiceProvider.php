<?php

namespace App\Providers;

use App\Contracts\DataStore;
use App\Services\JsonDataStore;
use App\Support\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Aplikasi ini tidak memakai database SQL: sesi, cache, dan antrean dipaksa ke file/sync.
        config(['session.driver' => 'file', 'cache.default' => 'file', 'queue.default' => 'sync']);

        // Nanti ganti ke GoogleSheetService::class setelah spreadsheet siap.
        $this->app->singleton(DataStore::class, JsonDataStore::class);
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            static $shared = null;
            if ($shared === null) {
                $u = Auth::user();
                $count = ($u && $u['role'] === 'pembeli')
                    ? array_sum(array_column(app(DataStore::class)->where('cart_items', ['user_id' => $u['id']]), 'qty'))
                    : 0;
                $shared = ['authUser' => $u, 'cartCount' => $count];
            }
            $view->with($shared);
        });
    }
}
