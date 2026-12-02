<?php

namespace App\Providers;

use App\Http\Middleware\EnsureRole;
use App\Models\StoreSetting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    private const TIMEZONE = 'Asia/Makassar';

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        config(['app.timezone' => self::TIMEZONE]);
        date_default_timezone_set(self::TIMEZONE);
        app()->setLocale('id');

        Route::aliasMiddleware('role', EnsureRole::class);
        Paginator::useBootstrapFive();

        Blade::directive('rupiah', fn (string $value) => "<?php echo 'Rp'.number_format((int) ($value), 0, ',', '.'); ?>");

        $store = null;
        View::composer('*', function ($view) use (&$store) {
            $store ??= StoreSetting::map();
            $view->with('store', $store);
        });
    }
}
