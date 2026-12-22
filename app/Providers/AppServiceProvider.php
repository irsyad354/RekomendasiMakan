<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::defaultView('vendor.pagination.jajan');
        Paginator::defaultSimpleView('vendor.pagination.jajan');
        Carbon::setLocale('id');

        // Di balik proxy HTTPS yang tidak meneruskan skema, ikuti skema APP_URL
        // agar aset dan tautan tidak terblokir sebagai mixed content.
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }
    }
}
