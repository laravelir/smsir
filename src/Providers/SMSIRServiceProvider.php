<?php

namespace Laravelir\SMSIR\Providers;

use App\Http\Kernel;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Laravelir\SMSIR\Console\Commands\InstallPackageCommand;
use Laravelir\SMSIR\Factory\DriverFactory;
use Laravelir\SMSIR\SMSIRManager;

class SMSIRServiceProvider extends ServiceProvider
{

    public function register()
    {
        $this->mergeConfigFrom(__DIR__ . "/../../config/smsir.php", 'smsir');

        $this->registerFacades();
    }


    public function boot()
    {
        $this->registerCommands();
    }

    private function registerFacades()
    {
        $this->app->singleton('smsir', function ($app) {
            $config = [];

            if (isset($app['config'])) {
                $config = $app['config']->get('smsir', []);
            }

            return new SMSIRManager(new DriverFactory(), $config);
        });

        $this->app->alias('smsir', SMSIRManager::class);
    }

    private function registerCommands()
    {
        if ($this->app->runningInConsole()) {

            $this->commands([
                InstallPackageCommand::class,
            ]);
        }
    }

    public function publishConfig()
    {
        $this->publishes([
            __DIR__ . '/../../config/smsir.php' => config_path('smsir.php')
        ], 'smsir-config');
    }
}
