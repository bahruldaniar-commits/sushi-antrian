<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'staf@sushi.test'],
            ['name' => 'Staf Sushi', 'password' => Hash::make('password'), 'email_verified_at' => now()],
        );

        $categories = [
            ['name' => 'Kecil', 'prefix' => 'A', 'min_people' => 1, 'max_people' => 2],
            ['name' => 'Sedang', 'prefix' => 'B', 'min_people' => 3, 'max_people' => 4],
            ['name' => 'Besar', 'prefix' => 'C', 'min_people' => 5, 'max_people' => null],
        ];

        $this->call(MenuSeeder::class);

        foreach ($categories as $c) {
            Category::updateOrCreate(['prefix' => $c['prefix']], $c);
        }
    }
}
