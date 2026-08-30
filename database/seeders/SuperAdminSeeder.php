<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $user =  User::firstOrCreate(['email' => 'sinahoshmand2498@gmail.com'] , [
               'email' => 'sinahoshmand2498@gmail.com',
               'password' => Hash::make('Sina24989824$'),
               'name' => 'SinaHoushmand',
         ]);

        $user->assignRole('super_admin');
    }
}
