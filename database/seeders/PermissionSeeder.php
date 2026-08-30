<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $data = [
            [
                'name' => 'super_admin_access',
                'status' => 1

            ],

            [
                'name' => 'manager_access',
                'status' => 1

            ],



            [
                'name' => 'teacher_access',
                'status' => 1

            ],

            [
                'name' => 'student_access',
                'status' => 1

            ],

            [
                'name' => 'writer_access',
                'status' => 1

            ],



        ];

        Permission::insert($data);
    }
}
