<?php




namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'admin@gmail.com'], // unique check
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );
    }
}


// namespace Database\Seeders;

// use Illuminate\Database\Seeder;
// use App\Models\Admin;
// use Illuminate\Support\Facades\Hash;

// class AdminSeeder extends Seeder
// {
//     public function run(): void
//     {
        // Admin::updateOrCreate(
        //     ['email' => 'admin@prominno.com'],
        //     [
        //         'name' => 'Super Admin',
        //         'password' => Hash::make('admin123'),
        //         'role' => 'admin',
        //     ]
        // );

//         Admin::create([
//     'name' => 'Admin',
//     'email' => 'admin@gmail.com',
//     'password' => Hash::make('password'),
//     'role' => 'admin'
// ]);
//     }

// }
