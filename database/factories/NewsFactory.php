<?php

namespace Database\Factories;

use App\Models\News;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class NewsFactory extends Factory
{
    protected $model = News::class;

    public function definition(): array
    {
        $createdAt = $this->faker->dateTimeBetween('-1 month', 'now');
        
        return [
            'user_id' => User::where('role', 'coach')->inRandomOrder()->first()?->id ?? User::factory(),
            'title' => $this->faker->sentence(6),
            'content' => $this->faker->paragraphs(4, true),
            'category' => $this->faker->randomElement(['info', 'promo', 'event', 'tips']),
            'image' => null, // Will be set manually if needed
            'is_published' => true,
            'published_at' => $createdAt,
            'created_at' => $createdAt,
        ];
    }
}