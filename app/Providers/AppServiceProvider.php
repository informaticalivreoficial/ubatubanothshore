<?php

namespace App\Providers;

use App\Models\Config;
use App\Models\Menu;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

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
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        config(['livewire.temporary_file_upload.disk' => 'local']);

        Schema::defaultStringLength(191);

        try {
            $Links = Menu::whereNull('id_pai')
                ->orderby('created_at', 'DESC')
                ->available()
                ->get();
            View()->share('Links', $Links);

            $configuracoes = Config::first();
            View()->share('configuracoes', $configuracoes);
        } catch (\Exception $e) {
            View()->share('Links', collect());
            View()->share('configuracoes', null);
        }

        Paginator::useBootstrap();
    }
}
