<?php

namespace GreenWorld\Storefront\Providers;

use GreenWorld\Storefront\Console\Commands\InstallCommand;
use GreenWorld\Storefront\View\Composers\AccountComposer;
use GreenWorld\Storefront\View\Composers\CheckoutComposer;
use GreenWorld\Storefront\View\Composers\LayoutComposer;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class StorefrontServiceProvider extends ServiceProvider
{
    /**
     * Register the package configuration and console commands.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(dirname(__DIR__).'/Config/system.php', 'core');

        $this->app->singleton(LayoutComposer::class);

        if ($this->app->runningInConsole()) {
            $this->commands([InstallCommand::class]);
        }
    }

    /**
     * Bootstrap translations, views, routes and view composers.
     */
    public function boot(): void
    {
        $this->loadTranslationsFrom(dirname(__DIR__).'/Resources/lang', 'greenworld');

        $this->loadViewsFrom(dirname(__DIR__).'/Resources/views', 'greenworld');

        Route::middleware(['web', 'shop'])->group(dirname(__DIR__).'/Routes/web.php');

        View::composer(['shop::*', 'greenworld::*'], LayoutComposer::class);

        View::composer([
            'shop::customers.account.index',
            'shop::customers.account.orders.index',
        ], AccountComposer::class);

        View::composer('shop::checkout.onepage.index', CheckoutComposer::class);
    }
}
