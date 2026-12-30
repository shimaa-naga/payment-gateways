<?php

namespace App\Providers;

use App\Interfaces\PaymentGatewayInterface;
use App\Services\MoyasarPaymentService;
use App\Services\MyFatoorahPaymentService;
use App\Services\MyFatoorahV3PaymentService;
use App\Services\PaymobPaymentService;
use App\Services\PaypalPaymentService;
use App\Services\TapPaymentService;
use Illuminate\Support\ServiceProvider;


class PaymentServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //if you have multi payment gateways and want to use one of them you shoud send the pramater with data
//        $this->app->singleton(PaymentGatewayInterface::class, function ($app) {
//            $gatewayType = request()->get('gateway_type');
//            return match ($gatewayType) {
//
//
//                default => throw new \Exception("Unsupported gateway type"),
//            };

//        $this->app->bind(PaymentGatewayInterface::class, PaymobPaymentService::class);
//        $this->app->bind(PaymentGatewayInterface::class, PaypalPaymentService::class);
//        $this->app->bind(PaymentGatewayInterface::class,MoyasarPaymentService::class);


        //if you have multi payment gateways and want to use one of them you shoud send the pramater with data
        $this->app->singleton(PaymentGatewayInterface::class, function ($app) {
            $gatewayType = request('gateway_type', 'myfatoorahv3');
            return match ($gatewayType) {
                'tap' => $app->make(TapPaymentService::class),
                'paymob' => $app->make(PaymobPaymentService::class),
                'myfatoorah' => $app->make(MyFatoorahPaymentService::class),
                'myfatoorahv3' => $app->make(MyFatoorahV3PaymentService::class),

        default => throw new \Exception("Unsupported gateway type")
            };
        });


    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}

