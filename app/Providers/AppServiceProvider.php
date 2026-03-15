<?php

namespace App\Providers;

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
    public static function formatCurrency($amount)
    {
        if (\Illuminate\Support\Facades\App::getLocale() === 'id') {
            return 'Rp ' . number_format($amount * 15000, 0, ',', '.');
        } else {
            return '$' . number_format($amount, 2);
        }
    }

    public function boot(): void
    {
        \Illuminate\Support\Facades\Blade::directive('currency', function ($expression) {
            return "<?php echo \App\Providers\AppServiceProvider::formatCurrency($expression); ?>";
        });
    }
}
