<?php

namespace Database\Seeders;

use App\Models\Tweet;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        Tweet::truncate();
        Tweet::factory(30)->create();

        // create 30 more tweets of even userids
        for($i = 1; $i < 31; $i++)
        {
            if($i % 2 == 0){
                Tweet::factory(30)->create(["user_id" => $i]);
            }
        }

        User::factory()->create(["name" => "Furrukh", "email" => "furrukhjamal@yahoo.com"]);
    }
}
