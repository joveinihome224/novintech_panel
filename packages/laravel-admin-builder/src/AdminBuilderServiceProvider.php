<?php

namespace NovinTech\AdminBuilder;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use NovinTech\AdminBuilder\Components\Ui\Button;
use NovinTech\AdminBuilder\Components\Ui\Dropdown;
use NovinTech\AdminBuilder\Components\Ui\Spinner;
use NovinTech\AdminBuilder\Console\Commands\AdminSyncRoutePermissionsCommand;
use NovinTech\AdminBuilder\Console\Commands\AdminCreateSuperAdminCommand;
use NovinTech\AdminBuilder\Console\Commands\SyncAdminPermissions;
use NovinTech\AdminBuilder\Http\Middleware\AuthorizeMiddleware;
use NovinTech\AdminBuilder\Http\Middleware\RedirectIfAdminAuthenticated;
use NovinTech\AdminBuilder\Services\Menu\MenuLoader;
use NovinTech\AdminBuilder\View\Components\Form\ErrorValidation;
use NovinTech\AdminBuilder\View\Components\Form\Password;
use NovinTech\AdminBuilder\View\Components\Form\Select;
use NovinTech\AdminBuilder\View\Components\Form\Text;

/**
 * Class AdminBuilderServiceProvider
 *
 * Main service provider responsible for registering and booting
 * all core services, components, and modules of the AdminBuilder package.
 */
class AdminBuilderServiceProvider extends ServiceProvider
{
    /**
     * Register package services.
     */
    public function register()
    {
        $this->app->singleton(MenuLoader::class);

        $this->registerCore();
    }

    /**
     * Bootstrap package services.
     */
    public function boot()
    {
        $this->runConsoleCommand();
        $this->loadInternalModules();
        $this->bootCore();
    }

    /**
     * Register console commands for the package.
     */
    protected function runConsoleCommand()
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                AdminSyncRoutePermissionsCommand::class,
                AdminCreateSuperAdminCommand::class,
                SyncAdminPermissions::class
            ]);
        }
    }

    /**
     * Register core configurations, components, and route macros.
     */
    protected function registerCore()
    {
        $this->loadCoreConfig();
        $this->loadCoreComponents();
        $this->addMacroToRoutes();
    }

    /**
     * Bootstrap core middlewares, assets, views, and translations.
     */
    protected function bootCore()
    {
        $this->loadCoreMiddlewares();
        $this->publishableCoreFile();
        $this->loadCoreViews();
        $this->loadCoreTranslation();
        $this->loadCoreRoutes();
        $this->mergeDynamicCoreTranslations();
    }

    /**
     * Register package middlewares in the application router.
     */
    protected function loadCoreMiddlewares()
    {
        $router = $this->app->make(\Illuminate\Routing\Router::class);
        $alias = config('adminbuilder.authorize_middleware', 'admin.authorize');

        $router->aliasMiddleware($alias, AuthorizeMiddleware::class);
        $router->aliasMiddleware('admin.guest', RedirectIfAdminAuthenticated::class);
    }

    /**
     * Define publishable package assets, configs, migrations, and language files.
     */
    protected function publishableCoreFile()
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/Resources/assets' => public_path('vendor/admin-builder'),
            ], 'core-assets');

            $this->publishes([
                __DIR__ . '/Config/adminbuilder.php' => config_path('adminbuilder.php'),
            ], 'core-config');

            $this->publishes([
                __DIR__ . '/Database/migrations' => database_path('migrations'),
            ], 'core-migrations');

            $this->publishes([
                __DIR__ . '/Lang' => resource_path('lang/vendor/admin-builder'),
            ], 'core-lang');
        }
    }

    /**
     * Load core views and register their corresponding view composers.
     */
    protected function loadCoreViews()
    {
        $this->loadViewsFrom(__DIR__ . '/Resources/views', 'core');
        $this->registerCoreViewComposers();
    }

    /**
     * Register core Blade components.
     */
    protected function loadCoreComponents()
    {
        Blade::component('text', Text::class);
        Blade::component('button', Button::class);
        Blade::component('dropdown', Dropdown::class);
        Blade::component('spinner', Spinner::class);
        Blade::component('select', Select::class);
        Blade::component('password', Password::class);
        Blade::component('error-validation', ErrorValidation::class);
    }

    /**
     * Load default core translations.
     */
    protected function loadCoreTranslation()
    {
        $this->loadTranslationsFrom(__DIR__ . '/Lang', "core");
    }

    public function loadCoreRoutes()
    {
        $this->loadRoutesFrom(__DIR__ . '/Builders/TableBuilder/Routes/table.php');
    }

    /**
     * Dynamically merge core translations, prioritizing user-published overrides.
     */
    protected function mergeDynamicCoreTranslations()
    {
        $locale = $this->app->getLocale();
        $userPath = resource_path("lang/vendor/admin/{$locale}");
        $packagePath = __DIR__ . "/Lang/{$locale}";
        $path = file_exists($userPath) ? $userPath : $packagePath;

        if (is_dir($path)) {
            $files = scandir($path);
            $translator = $this->app->make('translator');

            foreach ($files as $file) {
                if (str_ends_with($file, '.php')) {
                    $filePath = $path . '/' . $file;
                    $messages = include $filePath;
                    $group = pathinfo($file, PATHINFO_FILENAME);
                    $dottedMessages = \Illuminate\Support\Arr::dot($messages, "{$group}.");
                    $translator->addLines($dottedMessages, $locale);
                }
            }
        }
    }

    /**
     * Register 'withoutPermission' route macro to bypass permission synchronization.
     */
    protected function addMacroToRoutes()
    {
        $macro = function () {
            /** @var \Illuminate\Routing\Route $this */
            $this->defaults['bypass_permission'] = true;
            return $this;
        };

        if (class_exists(\Illuminate\Routing\Route::class)) {
            \Illuminate\Routing\Route::macro('withoutPermission', $macro);
        }

        if (class_exists(\Illuminate\Routing\RouteRegistrar::class)) {
            \Illuminate\Routing\RouteRegistrar::macro('withoutPermission', $macro);
        }
    }

    /**
     * Merge package core configurations.
     */
    protected function loadCoreConfig()
    {
        $this->mergeConfigFrom(__DIR__ . '/Config/adminbuilder.php', 'core');
    }

    /**
     * Register admin view composers.
     */
    protected function registerCoreViewComposers()
    {
        View::composer('*', function ($view) {
            $loader = app(MenuLoader::class);
            $menu = $loader->load();
            $view->with('adminMenu', $menu->toArray());
        });
    }

    /**
     * Auto-discover and register internal service providers in the Core directory.
     */
    protected function loadInternalModules()
    {
        $providers = glob(__DIR__ . '/Core/*/*ServiceProvider.php');

        foreach ($providers as $providerPath) {
            $relativePath = str_replace(__DIR__ . '/', '', $providerPath);
            $classWithExtension = str_replace('/', '\\', $relativePath);
            $className = 'NovinTech\\AdminBuilder\\' . substr($classWithExtension, 0, -4);

            if (class_exists($className)) {
                $this->app->register($className);
            }
        }
    }
}
