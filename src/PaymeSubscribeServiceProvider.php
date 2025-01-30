<?php

namespace Megago\PaymeSubscribe;

use Illuminate\Http\Client\PendingRequest;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class PaymeSubscribeServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('payme-subscribe')
            ->hasConfigFile();
    }

    public function bootingPackage()
    {
        parent::bootingPackage();
        PendingRequest::macro('xAuthHeader', function (string $method) {
            $this->options['headers']['X-Auth'] = $method;
            return $this;
        });
    }
}
