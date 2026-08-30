<?php

namespace Database\Seeders;


use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $roles = [
            'super_admin',
            'salon_owner',
            'customer',
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role] , [
                'name' => $role,
                'guard_name' => 'web',
            ]);
        }

    }
}
