<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::truncate();
        $user = [
            [
                'name' => 'Hamba Allah',
                'email' => 'admin@gmail.com',
                'phone' => '081212746860',
                'password' => bcrypt('admin123'),
                'role' => 'admin',
            ],
            [
                'name' => 'Budiman',
                'email' => 'budiman12@gmail.com',
                'phone' => '0812345678901',
                'role' => 'customer',
                'password' => bcrypt('budiman123'),
            ],
            [
                'name' => 'Shaviy',
                'email' => 'shaviy@gmail.com',
                'phone' => '083353222234',
                'role' => 'customer',
                'password' => bcrypt('shaviy123'),
            ],
            [
                'name' => 'Theodora Melati Audina',
                'email' => 'theodora@gmail.com',
                'phone' => '0812345678901',
                'role' => 'resepsionis',
                'password' => bcrypt('theodora123'),
            ],
        ];

        foreach ($user as $key => $value) {
            User::create($value);
        }
    }
}
