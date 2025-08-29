<?php

namespace Modules\Plan\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Plan\Providers\RouteServiceProvider;
use Modules\Plan\Providers\ConsoleServiceProvider;

class PlanServiceProvider extends ServiceProvider
{
    /**
     * Module name.
     *
     * @var string
     */
    protected $moduleName = 'Plan';

    /**
     * Lowercase module name.
     *
     * @var string
     */
    protected $moduleNameLower = 'plan';

    /**
     * Boot the application events.
     *
     * @return void
     */
    public function boot()
    {
        // Register configuration and views, and load migrations.
        $this->registerConfig();
        $this->registerViews();
        $this->loadMigrationsFrom(module_path($this->moduleName, 'Database/Migrations'));
    }

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
        // Register the Route Service Provider for handling module routes.
        $this->app->register(RouteServiceProvider::class);
    
    }

    /**
     * Register and merge module configuration.
     *
     * @return void
     */
    protected function registerConfig()
    {
        $this->publishes([
            module_path($this->moduleName, 'Config/config.php') => config_path($this->moduleNameLower . '.php'),
        ], 'config');

        $this->mergeConfigFrom(
            module_path($this->moduleName, 'Config/config.php'),
            $this->moduleNameLower
        );
    }

    /**
     * Register the module views.
     *
     * @return void
     */
    public function registerViews()
    {
        $viewPath = resource_path('views/modules/' . $this->moduleNameLower);
        $sourcePath = module_path($this->moduleName, 'Resources/views');

        $this->publishes([
            $sourcePath => $viewPath,
        ], [$this->moduleNameLower . '-module-views']);

        $this->loadViewsFrom(
            array_merge($this->getPublishableViewPaths(), [$sourcePath]),
            $this->moduleNameLower
        );
    }

    /**
     * Get an array of publishable view paths.
     *
     * @return array
     */
    private function getPublishableViewPaths(): array
    {
        $paths = [];
        foreach (\Config::get('view.paths') as $path) {
            if (is_dir($path . '/modules/' . $this->moduleNameLower)) {
                $paths[] = $path . '/modules/' . $this->moduleNameLower;
            }
        }
        return $paths;
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array
     */
    public function provides()
    {
        return [];
    }
}
