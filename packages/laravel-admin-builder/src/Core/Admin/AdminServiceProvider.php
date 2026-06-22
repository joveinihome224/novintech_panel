<?php

namespace NovinTech\AdminBuilder\Core\Admin;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

/**
 * Class AdminServiceProvider
 *
 * Responsible for bootstrapping the administrative module services,
 * including configuration loading, routing registration, views, and translations.
 *
 * @package NovinTech\AdminBuilder\Core\Admin
 */
class AdminServiceProvider extends ServiceProvider
{
    /**
     * The unique name identifier of the module.
     *
     * @var string
     */
    protected string $moduleName = 'admin';

    /**
     * Register any application services.
     *
     * Handles the initial registration phase, primarily merging configurations.
     *
     * @return void
     */
    public function register(): void
    {
        $this->registerConfigs();
    }

    /**
     * Bootstrap any application services.
     *
     * Executes bootstrapping tasks such as registering routes, loading views,
     * and setting up translation namespaces.
     *
     * @return void
     */
    public function boot(): void
    {
        $this->registerRoutes();

        // Load blade views with a namespaced identifier (e.g., 'core-admin::view_name')
        $this->loadViewsFrom(__DIR__ . '/resources/views', "core-{$this->moduleName}");

        // Load translation assets with a namespaced identifier (e.g., __('core-admin::messages.title'))
        $this->loadTranslationsFrom(__DIR__ . '/lang', "core-{$this->moduleName}");
    }

    /**
     * Dynamically scan and merge all configuration files within the module config directory.
     *
     * Configurations are merged using the pattern: "core.{moduleName}.{fileName}"
     * (e.g., core.admin.dashboard, core.admin.permissions)
     *
     * @return void
     */
    protected function registerConfigs(): void
    {
        $configDir = __DIR__ . '/config';

        if (! is_dir($configDir)) {
            return;
        }

        // Iterate through all PHP files in the configuration directory
        foreach (glob($configDir . '/*.php') as $configFile) {
            $fileBase = strtolower(basename($configFile, '.php'));
            $key = "core.{$this->moduleName}.{$fileBase}";

            $this->mergeConfigFrom($configFile, $key);
        }
    }

    /**
     * Register route groups for the admin module.
     *
     * Defines protected administrative management routes as well as
     * public/guest-accessible routes like authentication pages.
     *
     * @return void
     */
    protected function registerRoutes(): void
    {
        // Protected Admin Management Routes (Requires 'authorize' middleware)
        Route::middleware(['web', 'authorize'])
            ->prefix('admin/admins')
            ->name('admin.admins.')
            ->group(__DIR__ . '/routes/web.php');

        // General/Authentication Admin Routes
        Route::middleware(['web'])
            ->prefix('admin')
            ->name('admin.')
            ->group(__DIR__ . '/routes/auth.php');
    }
}
