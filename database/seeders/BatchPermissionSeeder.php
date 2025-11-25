<?php

namespace Database\Seeders;

use App\Enums\BatchPermissions;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class BatchPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        foreach (BatchPermissions::toArray() as $permission) {
            Permission::findOrCreate($permission);
        }
        // update cache to know about the newly created permissions (required if using WithoutModelEvents in seeders)
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

    }
}
