<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tweet>
 */
class TweetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "user_id" => User::factory(),
            "body" => fake()->sentence(30),
            "created_at" => fake()->dateTimeBetween("-30 days", now()),
            "commentsCounter" => fake()->numberBetween(0, 100),
            "likesCounter" => fake()->numberBetween(0, 100),
            "retweetsCounter" => fake()->numberBetween(0, 100),
        ];
    }
}
