<?php

namespace NovinTech\AdminBuilder\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;

class AdminSyncRoutePermissionsCommand extends Command
{
    protected $signature = 'admin:sync-route-permissions
                            {--prefix=admin : Only sync routes whose name starts with this prefix}
                            {--guard=web : Guard name to use for permissions}
                            {--locale= : Generate translations for this locale}
                            {--file=admin-permissions : Translation file name}
                            {--sync : Re-sync existing permissions and translations}';

    protected $description = 'Sync route permissions and optionally generate translations';

    public function handle(): int
    {
        $prefix = trim((string) $this->option('prefix'));
        $guard = trim((string) $this->option('guard'));
        $locale = $this->option('locale');
        $file = trim((string) $this->option('file'));
        $sync = $this->option('sync');

        $this->info("Prefix: {$prefix}");
        $this->info("Guard: {$guard}");
        $this->info("Sync mode: " . ($sync ? 'ON' : 'OFF'));

        if ($locale) {
            $this->info("Translations: {$locale}/{$file}.php");
        }

        $routes = Route::getRoutes();

        $permissionsCreated = 0;
        $permissionsUpdated = 0;
        $permissionsSkipped = 0;

        $translationsCreated = 0;
        $translationsUpdated = 0;
        $translationsSkipped = 0;

        $existingPermissions = Permission::where('guard_name', $guard)
            ->pluck('name')
            ->all();

        $existingPermissions = array_flip($existingPermissions);

        $translations = [];
        $translationsPath = null;

        if ($locale) {
            $translationsPath = $this->translationFilePath($locale, $file);
            $translations = $this->loadTranslations($translationsPath);
        }

        foreach ($routes as $route) {

            $routeName = $route->getName();

            if (! $this->shouldSyncRoute($routeName, $prefix)) {
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | Permission sync
            |--------------------------------------------------------------------------
            */

            if (isset($existingPermissions[$routeName])) {

                if ($sync) {

                    Permission::updateOrCreate(
                        ['name' => $routeName, 'guard_name' => $guard],
                        []
                    );

                    $permissionsUpdated++;

                    $this->line("  ↻ Synced permission: {$routeName}");

                } else {

                    $permissionsSkipped++;
                }

            } else {

                Permission::create([
                    'name' => $routeName,
                    'guard_name' => $guard,
                ]);

                $permissionsCreated++;

                $this->line("  + Created permission: {$routeName}");
            }

            /*
            |--------------------------------------------------------------------------
            | Translation sync
            |--------------------------------------------------------------------------
            */

            if (! $locale) {
                continue;
            }

            $label = $this->makeTranslationLabel($routeName, $prefix, $locale);

            if ($sync) {

                Arr::set($translations, $routeName, $label);

                $translationsUpdated++;

                $this->line("  ↻ Synced translation: {$routeName}");

            } else {

                if (! Arr::has($translations, $routeName)) {

                    Arr::set($translations, $routeName, $label);

                    $translationsCreated++;

                    $this->line("  + Added translation: {$routeName}");

                } else {

                    $translationsSkipped++;
                }
            }
        }

        if ($locale) {
            $this->writeTranslations($translationsPath, $translations);
        }

        $this->newLine();

        $this->info('Permission Sync Complete');

        $this->info("Permissions Created: {$permissionsCreated}");
        $this->info("Permissions Updated: {$permissionsUpdated}");
        $this->info("Permissions Skipped: {$permissionsSkipped}");

        if ($locale) {
            $this->info("Translations Created: {$translationsCreated}");
            $this->info("Translations Updated: {$translationsUpdated}");
            $this->info("Translations Skipped: {$translationsSkipped}");
            $this->info("Translation File: {$translationsPath}");
        }

        return Command::SUCCESS;
    }

    protected function shouldSyncRoute(?string $routeName, string $prefix): bool
    {
        if (! $routeName) {
            return false;
        }

        return $routeName === $prefix || str_starts_with($routeName, $prefix . '.');
    }

    protected function translationFilePath(string $locale, string $file): string
    {
        $base = function_exists('lang_path')
            ? lang_path($locale)
            : resource_path("lang/{$locale}");

        return $base . DIRECTORY_SEPARATOR . $file . '.php';
    }

    protected function loadTranslations(string $path): array
    {
        if (! file_exists($path)) {
            return [];
        }

        $translations = require $path;

        return is_array($translations) ? $translations : [];
    }

    protected function writeTranslations(string $path, array $translations): void
    {
        $directory = dirname($path);

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $this->sortRecursive($translations);

        $content = "<?php\n\nreturn " . $this->arrayToPhp($translations) . ";\n";

        file_put_contents($path, $content);
    }

    protected function sortRecursive(array &$array): void
    {
        ksort($array);

        foreach ($array as &$value) {
            if (is_array($value)) {
                $this->sortRecursive($value);
            }
        }
    }

    protected function arrayToPhp(array $array, int $indent = 0): string
    {
        $spaces = str_repeat('    ', $indent);
        $next = str_repeat('    ', $indent + 1);

        if ($array === []) {
            return '[]';
        }

        $content = "[\n";

        foreach ($array as $key => $value) {

            $content .= $next . var_export($key, true) . ' => ';

            if (is_array($value)) {
                $content .= $this->arrayToPhp($value, $indent + 1);
            } else {
                $content .= var_export($value, true);
            }

            $content .= ",\n";
        }

        $content .= $spaces . ']';

        return $content;
    }

    protected function makeTranslationLabel(string $routeName, string $prefix, string $locale): string
    {
        $parts = explode('.', $routeName);

        if (($parts[0] ?? null) === $prefix) {
            array_shift($parts);
        }

        $action = array_pop($parts);
        $resource = implode(' ', $parts);

        if ($locale === 'fa') {
            return $this->makePersianLabel($resource, $action);
        }

        return $this->makeEnglishLabel($resource, $action);
    }

    protected function makeEnglishLabel(string $resource, ?string $action): string
    {
        $resource = Str::of($resource)
            ->replace(['-', '_', '.'], ' ')
            ->headline()
            ->toString();

        $actionLabel = match ($action) {
            'index' => 'View List',
            'show' => 'View Details',
            'create' => 'Create Form',
            'store' => 'Create',
            'edit' => 'Edit Form',
            'update' => 'Update',
            'destroy', 'delete' => 'Delete',
            default => Str::headline($action ?? ''),
        };

        return trim($actionLabel . ' ' . $resource);
    }

    protected function makePersianLabel(string $resource, ?string $action): string
    {
        $resource = Str::of($resource)
            ->replace(['-', '_', '.'], ' ')
            ->toString();

        $actionLabel = match ($action) {
            'index' => 'لیست',
            'show' => 'جزئیات',
            'create' => 'درج',
            'store' => 'عملیات درج',
            'edit' => 'ویرایش',
            'update' => 'عملیات ویرایش',
            'destroy', 'delete' => 'حذف',
            default => $action,
        };

        return trim($actionLabel . ' ' . $resource);
    }
}
