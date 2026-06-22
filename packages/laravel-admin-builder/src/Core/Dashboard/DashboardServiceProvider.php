<?php

namespace NovinTech\AdminBuilder\Core\Dashboard;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

/**
 * Class DashboardServiceProvider
 *
 * This provider handles the lifecycle of the Dashboard module,
 * managing its configurations, translations, views, and core administrative routes.
 *
 * @package NovinTech\AdminBuilder\Core\Dashboard
 */
class DashboardServiceProvider extends ServiceProvider
{
    /**
     * The internal identifier for this module.
     *
     * @var string
     */
    protected string $moduleName = 'dashboard';

    /**
     * Register module-specific services.
     *
     * Initiates the registration process, primarily focusing on
     * merging configuration files into the application's global config.
     *
     * @return void
     */
    public function register(): void
    {
        $this->registerConfigs();
    }

    /**
     * Bootstrap module-specific services.
     *
     * Sets up the dashboard routes and registers assets like views and
     * translation files with their respective namespaces.
     *
     * @return void
     */
    public function boot(): void
    {
        $this->registerRoutes();

        // Register views under the 'core-dashboard' namespace
        $this->loadViewsFrom(__DIR__ . '/resources/views', "core-{$this->moduleName}");

        // Register translations under the 'core-dashboard' namespace
        $this->loadTranslationsFrom(__DIR__ . '/lang', "core-{$this->moduleName}");
    }

    /**
     * Dynamically discover and merge configuration files from the module's config directory.
     *
     * Each configuration file found will be merged under the key:
     * "core.{moduleName}.{filename}" (e.g., core.dashboard.settings)
     *
     * @return void
     */
    protected function registerConfigs(): void
    {
        $configDir = __DIR__ . '/config';

        if (! is_dir($configDir)) {
            return;
        }

        // Scan all .php files in the config directory
        foreach (glob($configDir . '/*.php') as $configFile) {
            $fileBase = strtolower(basename($configFile, '.php'));
            $key = "core.{$this->moduleName}.{$fileBase}";

            $this->mergeConfigFrom($configFile, $key);
        }
    }

    /**
     * Register the main administrative routes for the dashboard.
     *
     * These routes are protected by the 'authorize' middleware to ensure
     * only authorized administrators can access the dashboard interface.
     *
     * @return void
     */
    protected function registerRoutes(): void
    {
        Route::middleware(['web', 'authorize'])
            ->prefix('admin')
            ->name('admin.')
            ->group(__DIR__ . '/routes/web.php');
    }
}
