<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Role::findOrCreate('Super Admin', 'web');
        $customer = Role::findOrCreate('Customer', 'web');

        $this->call([
            CountrySeeder::class,
            CompanySectorSeeder::class,
            PermissionSeeder::class,
            SuperAdminSeeder::class,
        ]);

        if ($customer->wasRecentlyCreated) {
            $customer->givePermissionTo(['view-space-menu', 'view-booking-submenu']);
        }
    }
}
