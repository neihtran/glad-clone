<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // <-- thêm dòng này

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('123456'), // <-- dùng Hash::make, đừng dùng bcrypt()
                'role' => 'admin',
            ]
        );

        $this->call([
            CatalogSeeder::class,
            PagesSeeder::class,
        ]);
    }
}
