<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {

        Storage::disk('public')->put('patient.png', config('app.url').'images/patient.png');
        Storage::disk('public')->put('doctor.png', config('app.url').'images/doctor.png');

        $this->call(RoleSeeder::class);
        User::create([
            'name' =>'Admin',
            'email' =>'talibhussain@gmail.com',
            'password' =>bcrypt('admin123'),
            'role_id'=>1,
            'created_at' =>now(),
        ]);

        User::create([
            'name' =>'Accountant',
            'email' =>'accountant@gmail.com',
            'password' =>bcrypt('accountant123'),
            'role_id'=>2,
            'created_at' =>now(),
        ]);

        User::create([
            'name' =>'Receptionist',
            'email' =>'receptionist@gmail.com',
            'password' =>bcrypt('receptionist123'),
            'role' =>'store man',
            'created_at' =>now(),
        ]);
        User::create([
            'name' =>'Doctor',
            'email' =>'doctor@gmail.com',
            'password' =>bcrypt('doctor123'),
            'role' =>'doctor',
            'created_at' =>now(),
        ]);
        User::create([
            'name' =>'Pharmacist',
            'email' =>'pharmacist@gmail.com',
            'password' =>bcrypt('pharmacist123'),
            'role' =>'PA',
            'created_at' =>now(),
        ]);

        User::create([
            'name' =>'Pathologist',
            'email' =>'pathologist@gmail.com',
            'password' =>bcrypt('pathologist123'),
            'role' =>'PA',
            'created_at' =>now(),
        ]);

        User::create([
            'name' =>'Radiologist',
            'email' =>'radiologist@gmail.com',
            'password' =>bcrypt('radiologist123'),
            'role' =>'PA',
            'created_at' =>now(),
        ]);

        User::create([
            'name' =>'Patient',
            'email' =>'patient@gmail.com',
            'password' =>bcrypt('patient123'),
            'role' =>'PA',
            'created_at' =>now(),
        ]);

        $this->call([
            SettingSeeder::class,
            employeeSeeder::class,
            // patientSeeder::class,
            blockSeeder::class,
            departmentSeeder::class,
            doctorSeeder::class,
            HodSeeder::class,
            roomSeeder::class,
            bedsSeeder::class,
            medicineSeeder::class,
            ]);

        // \App\Models\User::factory(10)->create();
    }
}
