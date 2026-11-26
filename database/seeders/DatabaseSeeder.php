<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

       User::create([
           "nickname" => "admin",
           "email" => "rtub@mail.ru",
           "password" => "rtub2!1",
           "birthdate" => '2024-07-11',
           "superuser" => true,
       ]);
        User::create([
            "nickname" => "user123",
            "email" => "rtub1@mail.ru",
            "password" => "rtub2!1",
            "birthdate" => '2024-07-11',
            "superuser" => false,
        ])->videos()->create([
            'name' => fake()->name(),
            "description" => "fake",
            "video" => "",
            "preview" => "",
        ]);

    }
}
