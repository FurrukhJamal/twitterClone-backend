<?php

namespace Database\Seeders;

use App\Models\Follow;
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
        
        // Before follows implementation 
        // Tweet::truncate();
        // Tweet::factory(30)->create();

        // // create 30 more tweets of even userids
        // for($i = 1; $i < 31; $i++)
        // {
        //     if($i % 2 == 0){
        //         Tweet::factory(30)->create(["user_id" => $i]);
        //     }
        // }

        $me = User::factory()->create([
            "name" => "Furrukh", 
            "email" => "furrukh@example.com", 
            "avatar" => "https://www.gravatar.com/avatar/?d=mp",
            "username" => "furrukh",
            "location" => "Karachi, Pakistan"
        ]);
        //this $me user follows himself to have his tweets displayed in his feed
        Follow::create(["user_id" => $me->id, "following_user_id" => $me->id]);

        //99 more users
        for($i = 2; $i <= 100; $i++){
            // User::factory()->create(["name" => "Person " . "{$i}"]);
            User::factory()->create();
        }
        
        //first 20 users from id 2 to 22 follow each other
        for($i = 2 ; $i <= 20; $i++){
            //create one tweet for this user
            Tweet::factory(30)->create(["user_id" => $i]);
            for($j = 2; $j <= 20; $j++){
                Follow::create(["user_id" => $i, "following_user_id" => $j]);
            }
        }

        // creating the similar relationships for the rest
        for($i = 21 ; $i <= 40; $i++){
            //create one tweet for this user
            Tweet::factory(20)->create(["user_id" => $i]);
            for($j = 21; $j <= 40; $j++){
                Follow::create(["user_id" => $i, "following_user_id" => $j]);
            }
        }

        for($i = 41 ; $i <= 60; $i++){
            //create one tweet for this user
            Tweet::factory(20)->create(["user_id" => $i]);
            for($j = 41; $j <= 60; $j++){
                Follow::create(["user_id" => $i, "following_user_id" => $j]);
            }
        }

        for($i = 61 ; $i <= 80; $i++){
            //create one tweet for this user
            Tweet::factory(20)->create(["user_id" => $i]);
            for($j = 61; $j <= 80; $j++){
                Follow::create(["user_id" => $i, "following_user_id" => $j]);
            }
        }

        for($i = 81 ; $i <= 100; $i++){
            //create one tweet for this user
            Tweet::factory(20)->create(["user_id" => $i]);
            for($j = 81; $j <= 100; $j++){
                Follow::create(["user_id" => $i, "following_user_id" => $j]);
            }
        }
    }
}
