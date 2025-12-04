<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ================================
        // CREATE ADMIN USER
        // ================================
      //  $admin = User::create([
          //  'name' => 'admin',
          //  'email' => 'admin@gmail.com',
          //  'password' => Hash::make('password'),
     //   ]);

      //  $adminRole = Role::where('name', 'admin')->first();

      //  if ($adminRole) {
  //          $admin->assignRole($adminRole);
   //     } else {
    //        $this->command->error("Role 'admin' not found.");
   //     }


        // ================================
        // CREATE CUSTOMER USER
        // ================================
        $customer = User::create([
            'name'  => 'customer',
            'email' => 'customer@gmail.com',
            'password' => Hash::make('password'),
        ]);

        $customerRole = Role::where('name', 'customer')->first();

        if ($customerRole) {
            $customer->assignRole($customerRole);
        } else {
            $this->command->error("Role 'customer' not found.");
        }
    }
}
