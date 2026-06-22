<?php

namespace NovinTech\AdminBuilder\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use NovinTech\AdminBuilder\Core\Admin\app\Models\Admin;
use Spatie\Permission\Models\Role;

/**
 * Class AdminCreateSuperAdminCommand
 *
 * Artisan command to bootstrap and create the initial default Super Admin user
 * and assign them the highest level of administrative roles and permissions.
 *
 * @package NovinTech\AdminBuilder\Console\Commands
 */
class AdminCreateSuperAdminCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:create-super-admin';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create default super admin user';

    /**
     * Execute the console command.
     *
     * This method handles the creation of the 'super_admin' role, registers
     * the default admin user credentials, and associates the role with the user.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Creating default super admin...');

        // Step 1: Retrieve or create the 'super_admin' role with configured guard
        $role = Role::firstOrCreate([
            'name' => 'super_admin',
            'sort' => '1',
            'guard_name' => config("adminbuilder.guard"),
        ]);

        // Step 2: Retrieve or create the default Admin user
        $user = Admin::firstOrCreate(
            ['username' => 'novintech'], // Unique identifier condition
            [
                'first_name' => 'NovinTech',
                'email' => 'info@novintech.com',
                'password' => Hash::make('novintech'),
                'sort' => '1',
            ]
        );

        // Step 3: Assign the 'super_admin' role to the user if not already assigned
        if (!$user->hasRole('super_admin')) {
            $user->assignRole($role);
        }

        // Step 4: Display success message and credentials in the console
        $this->info('✅ Super admin user created successfully.');
        $this->info('Username: novintech');
        $this->info('Password: novintech');

        return Command::SUCCESS;
    }
}
