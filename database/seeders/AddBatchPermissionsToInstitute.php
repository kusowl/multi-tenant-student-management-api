<?php

namespace Database\Seeders;

use App\Enums\BatchPermissions;
use App\Enums\Roles;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AddBatchPermissionsToInstitute extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = Role::findByName(Roles::Institute->value);
        $role->givePermissionTo(Permission::findByName(BatchPermissions::CreateBatch->value));
        $role->givePermissionTo(Permission::findByName(BatchPermissions::EditBatch->value));
        $role->givePermissionTo(Permission::findByName(BatchPermissions::DeleteBatch->value));
    }
}
