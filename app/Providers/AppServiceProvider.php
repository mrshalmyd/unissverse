<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Gunakan view pagination custom (dark mode)
        Paginator::defaultView('vendor.pagination.custom');
        Paginator::defaultSimpleView('vendor.pagination.custom');

        // Blade directive: cek apakah user follow orang lain
        Blade::directive('following', function ($expression) {
            return "<?php if(auth()->check() && auth()->user()->isFollowing($expression)): ?>";
        });
        Blade::directive('endfollowing', function () {
            return "<?php endif; ?>";
        });
    }
}
