<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PermissionSeederTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'permissions_test', 'database.connections.permissions_test' => [
            'driver' => 'sqlite', 'database' => ':memory:', 'foreign_key_constraints' => true,
        ]]);
        require_once database_path('migrations/2026_02_08_000000_create_permission_tables.php');
        (new \CreatePermissionTables())->up();
    }

    public function test_sync_preserves_ids_and_grants_and_prunes_obsolete_permissions(): void
    {
        $role = Role::create(['name' => 'Finance']);
        $existing = Permission::create(['name' => 'view-company-menu']);
        $role->givePermissionTo($existing);
        $role->givePermissionTo(Permission::create(['name' => 'VIEW_COMPANY_MENU']));
        $role->givePermissionTo(Permission::create(['name' => 'MANAGE_INVOICES']));
        $role->givePermissionTo(Permission::create(['name' => 'obsolete']));
        $legacy = Permission::create(['name' => 'CREATE_DEFAULT_SETTINGS']);
        DB::table('model_has_permissions')->insert([
            'permission_id' => $legacy->id, 'model_type' => User::class, 'model_id' => 10,
        ]);

        $this->seed(PermissionSeeder::class);
        $this->assertEqualsCanonicalizing(PermissionSeeder::PERMISSIONS, Permission::pluck('name')->all());
        $this->assertSame($existing->id, Permission::findByName('view-company-menu')->id);
        $role->refresh();
        $this->assertTrue($role->hasPermissionTo('view-company-menu'));
        $this->assertTrue($role->hasPermissionTo('create-invoice'));
        $this->assertTrue($role->hasPermissionTo('view-invoice'));
        $this->assertFalse($role->hasPermissionTo('approve-discount'));
        $this->assertDatabaseHas('model_has_permissions', [
            'model_id' => 10, 'permission_id' => Permission::findByName('update-default-settings')->id,
        ]);
        $rows = DB::table('permissions')->orderBy('id')->get();
        $this->seed(PermissionSeeder::class);
        $this->assertEquals($rows, DB::table('permissions')->orderBy('id')->get());
    }

    public function test_sidebar_and_routes_require_both_permissions_and_creation_is_independent(): void
    {
        $this->seed(PermissionSeeder::class);
        $admin = (new User(['id' => 11]))->setConnection('permissions_test');
        $admin->exists = true;
        $admin->assignRole(Role::create(['name' => 'Super Admin']));
        $this->actingAs($admin);
        $main = view('layouts.sidebar')->render();
        session(['moduleNo' => 2]);
        $promotion = view('layouts.sidebar')->render();
        $this->assertStringNotContainsString(route('companies.index'), $promotion);
        $this->assertStringNotContainsString(route('promotion_events.index'), $main);
        session(['moduleNo' => 1]);

        $pages = 0;
        foreach (Route::getRoutes() as $route) {
            $middleware = $route->middleware();
            $submenus = preg_grep('/^can:view-.*-submenu$/', $middleware);
            if (!$submenus) {
                continue;
            }
            $this->assertCount(1, preg_grep('/^can:view-.*-menu$/', $middleware));
            $this->assertStringContainsString(route($route->getName()), $main.$promotion);
            $pages++;
        }
        $this->assertSame(63, $pages);
        $this->assertFalse(Route::has('system_menus_level_one.index'));
        $this->assertFalse(Route::has('permissions.store'));
        $user = (new User(['id' => 10]))->setConnection('permissions_test');
        $user->exists = true;
        $this->actingAs($user);
        $user->givePermissionTo('view-company-menu');
        $this->assertStringNotContainsString('Companies', view('layouts.sidebar')->render());
        $user->givePermissionTo('view-company-submenu');
        $this->assertStringContainsString(route('companies.index'), view('layouts.sidebar')->render());
        $this->assertFalse($user->can('create-company'));
        $this->assertFalse($user->can('update-company'));
        $user->givePermissionTo('create-company');
        $this->assertTrue($user->can('create-company'));
    }

    public function test_application_permission_checks_are_registered(): void
    {
        $used = [];
        foreach ([app_path(), resource_path('views'), base_path('routes')] as $directory) {
            foreach (\Illuminate\Support\Facades\File::allFiles($directory) as $file) {
                if ($file->getExtension() !== 'php') {
                    continue;
                }
                preg_match_all('/(?:->(?:can|cannot|authorize)\s*\(\s*|@can(?:not)?\s*\(\s*)[\x27"]([\w-]+)|[\x27"]can:([\w-]+)/',
                    $file->getContents(), $matches, PREG_SET_ORDER);
                foreach ($matches as $match) {
                    $used[] = $match[1] ?: $match[2];
                }
            }
        }

        $this->assertSame([], array_diff(array_unique($used), PermissionSeeder::PERMISSIONS));
        $this->assertSame(PermissionSeeder::PERMISSIONS, array_unique(PermissionSeeder::PERMISSIONS));
    }
}
