<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{User, Role, Permission};
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $perms = [];
        foreach (['roles.view' => 'View roles', 'roles.manage' => 'Manage roles'] as $n => $l) $perms[$n] = Permission::firstOrCreate(['name' => $n], ['label' => $l]);
        $admin = Role::firstOrCreate(['name' => 'admin'], ['label' => 'Administrator']);
        $admin->permissions()->sync(array_values(array_map(fn($p) => $p->id, $perms)));
        $u = User::firstOrCreate(['email' => 'admin@example.com'], ['name' => 'Administrator', 'password' => Hash::make('password')]);
        $u->roles()->syncWithoutDetaching([$admin->id]);
    }
}
