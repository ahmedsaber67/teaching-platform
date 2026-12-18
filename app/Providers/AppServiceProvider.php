<?php

namespace App\Providers;

use App\Services\Payments\FawryGateway;
use App\Services\Payments\PaymentGateway;
use App\Services\Payments\PaymobGateway;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(PaymentGateway::class, function ($app) {
            return match (config('services.payment.default')) {
                'fawry' => new FawryGateway(config('services.payment.fawry')),
                default => new PaymobGateway(config('services.payment.paymob')),
            };
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // no paginator preset: the site ships its own CSS, not Bootstrap or Tailwind
    }
}
