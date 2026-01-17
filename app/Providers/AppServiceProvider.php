<?php

namespace App\Providers;

use App\Services\Payments\Gateways\MidtransGateway;
use App\Services\Payments\Gateways\StripeGateway;
use App\Services\Payments\Gateways\XenditGateway;
use App\Services\Payments\PaymentService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(PaymentService::class, function () {
            $service = new PaymentService();
            $service->register('midtrans', new MidtransGateway());
            $service->register('xendit', new XenditGateway());
            $service->register('stripe', new StripeGateway());

            return $service;
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
