<?php

namespace App\Providers;

use App\Models\Product;
use App\Models\User;
use App\Services\CartService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CartService::class);
    }

    public function boot(): void
    {
        // Locale Carbon ke Indonesia agar translatedFormat() pakai nama bulan bahasa Indonesia
        Carbon::setLocale('id');

        // Bind 'customer' parameter ke model User
        Route::model('customer', User::class);

        Blade::directive('currency', fn (string $expression): string => "<?php echo app(\\App\\Support\\CurrencyFormatter::class)->format({$expression}); ?>");

        // Share data stok rendah ke semua view admin (sidebar)
        View::composer('components.admin-sidebar', function ($view): void {
            $lowStockCount = Product::where('stok', '<=', 5)->where('stok', '>', 0)->count();
            $outOfStockCount = Product::where('stok', 0)->count();
            $view->with('sidebarLowStockCount', $lowStockCount + $outOfStockCount);
        });
    }
}
