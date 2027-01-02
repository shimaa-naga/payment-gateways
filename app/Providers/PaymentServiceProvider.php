<?php

namespace App\Providers;

use App\Interfaces\PaymentGatewayInterface;
use App\Services\GeideaPaymentService;
use App\Services\MoyasarPaymentService;
use App\Services\MyFatoorahPaymentService;
use App\Services\MyFatoorahV3PaymentService;
use App\Services\PaymobPaymentService;
use App\Services\PaypalPaymentService;
use App\Services\StripePaymentService;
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
//                default => throw new \Exception("Unsupported gateway type"),
//            };

//        $this->app->bind(PaymentGatewayInterface::class, PaymobPaymentService::class);
//        $this->app->bind(PaymentGatewayInterface::class, PaypalPaymentService::class);


        //if you have multi payment gateways and want to use one of them you shoud send the pramater with data
        $this->app->singleton(PaymentGatewayInterface::class, function ($app) {

            $gatewayType = request('gateway_type', 'tap');

            return match ($gatewayType) {
                'paymob' => $app->make(PaymobPaymentService::class),
                'paypal' => $app->make(PaypalPaymentService::class),
                'tap' => $app->make(TapPaymentService::class),
                'moyasar' => $app->make(MoyasarPaymentService::class),
                'stripe' => $app->make(StripePaymentService::class),
                'geidea' => $app->make(GeideaPaymentService::class),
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

