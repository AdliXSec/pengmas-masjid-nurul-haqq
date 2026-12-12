<?php

namespace App\Providers;

use App\Support\SiteContact;
use App\Support\SiteTraffic;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(SiteContact::class);
        $this->app->scoped(SiteTraffic::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Batasi percobaan login di tingkat route (HTTP 429 + header Retry-After):
        // maks. 5 percobaan/menit per kombinasi email+IP dan 10 percobaan/menit per IP
        // untuk mencegah brute force maupun password spraying dengan email acak.
        RateLimiter::for('login', function (Request $request): array {
            $email = Str::transliterate(Str::lower((string) $request->input('email')));

            return [
                Limit::perMinute(5)->by('login-email-ip|'.$email.'|'.$request->ip()),
                Limit::perMinute(10)->by('login-ip|'.$request->ip()),
            ];
        });

        // Semua pagination memakai desain situs (lihat resources/views/partials/pagination.blade.php).
        Paginator::defaultView('partials.pagination');

        // Kontak masjid & statistik pengunjung tersedia di semua halaman publik.
        View::composer(['pages.*', 'layouts.app', 'components.site-footer'], function ($view): void {
            $view->with('siteContact', $this->app->make(SiteContact::class));
            $view->with('siteTraffic', $this->app->make(SiteTraffic::class));
        });
    }
}
