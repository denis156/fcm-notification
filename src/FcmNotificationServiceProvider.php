<?php

namespace Denis156\FcmNotification;

use Illuminate\Support\ServiceProvider;
use Denis156\FcmNotification\Commands\CopyAssetsCommand;

class FcmNotificationServiceProvider extends ServiceProvider
{
    /**
     * Daftarkan layanan ke dalam container.
     */
    public function register(): void
    {
        $this->app->singleton(FcmNotification::class, function () {
            return new FcmNotification;
        });
    }

    /**
     * Inisialisasi layanan plugin.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                CopyAssetsCommand::class,
            ]);
        }
    }
}
