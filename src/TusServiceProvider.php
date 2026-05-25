<?php

namespace ArthurPatriot\Tus;

use ArthurPatriot\Tus\Commands\TusPruneExpiredUploadsCommand;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use ArthurPatriot\Tus\Contracts\LocationResolver;
use ArthurPatriot\Tus\Support\DefaultLocationResolver;

class TusServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('laravel-tus')
            ->hasConfigFile('tus')
            //->hasRoute('tus')
            ->hasCommand(TusPruneExpiredUploadsCommand::class);
    }

    public function registeringPackage(): void
    {
        // Allow consumers to override the resolver via config('tus.location_resolver') binding or container binding
        $this->app->bind(LocationResolver::class, function ($app) {
            $class = config('tus.location_resolver');
            if (is_string($class) && class_exists($class)) {
                return $app->make($class);
            }

            return $app->make(DefaultLocationResolver::class);
        });
    }
}
