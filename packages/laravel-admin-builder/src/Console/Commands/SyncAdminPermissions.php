<?php

namespace NovinTech\AdminBuilder\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Str;

/**
 * Class SyncAdminPermissions
 *
 * Synchronizes application routes with Spatie's permission system.
 * It scans all routes, identifies administrative ones, and registers them
 * as permissions unless they are explicitly marked to be bypassed.
 *
 * @package NovinTech\AdminBuilder\Console\Commands
 */
class SyncAdminPermissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:sync-permissions {--guard=admin : The guard name for the permissions}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Extract all admin routes and register them in Spatie permissions table except excluded ones';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(): int
    {
        $guard = $this->option('guard');
        $this->info("Extracting routes for guard: {$guard}...");

        $routes = Route::getRoutes();
        $permissionsCount = 0;

        foreach ($routes as $route) {
            $routeName = $route->getName();

            // 1. Verify if the route has a name and belongs to the admin section
            if ($routeName && (Str::startsWith($routeName, 'admin.') || $this->isAdminRoute($route))) {

                // 2. Check for bypass macro: Skip if 'withoutPermission' was used on the route
                if (isset($route->defaults['bypass_permission']) && $route->defaults['bypass_permission'] === true) {
                    $this->line("<comment>Skipped (Bypassed):</comment> {$routeName}");
                    continue;
                }

                // 3. Ensure uniqueness and register in Spatie's permission database
                $exists = Permission::where('name', $routeName)
                    ->where('guard_name', $guard)
                    ->exists();

                if (!$exists) {
                    Permission::create([
                        'name' => $routeName,
                        'guard_name' => $guard
                    ]);
                    $this->line("<info>Created:</info> {$routeName}");
                    $permissionsCount++;
                }
            }
        }

        $this->info("Operation completed successfully. {$permissionsCount} new permissions added.");

        return Command::SUCCESS;
    }

    /**
     * Determine if the given route is considered an administrative route.
     *
     * Checks if the route utilizes specific admin-related middlewares.
     *
     * @param \Illuminate\Routing\Route $route
     * @return bool
     */
    protected function isAdminRoute($route): bool
    {
        $middlewares = $route->gatherMiddleware();

        return in_array('admin.auth', $middlewares) ||
               in_array('admin.authorize', $middlewares);
    }
}
