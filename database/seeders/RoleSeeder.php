<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Role::create([
            "name"=>"admin"
        ]);
        
        Role::create([
            "name"=>"accountant"
        ]);

        Role::create([
            "name"=>"receptionist"
        ]);

        Role::create([
            "name"=>"doctor"
        ]);

        Role::create([
            "name"=>"pharmacist"
        ]);

        Role::create([
            "name"=>"pathologist"
        ]);

        Role::create([
            "name"=>"radiologist"
        ]);

        Role::create([
            "name"=>"patient"
        ]);
    }
}
