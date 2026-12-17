<?php

namespace Database\Factories;

use App\Models\Profile;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Profile>
 */
class ProfileFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->name();

        return [
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100, 999),
            'edit_token' => Str::random(40),
            'name' => $name,
            'headline' => fake()->jobTitle(),
            'bio' => fake()->sentence(12),
            'email' => fake()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'whatsapp' => '62812'.fake()->numerify('########'),
            'location' => fake()->city(),
            'website' => fake()->url(),
            'avatar_url' => null,
            'theme' => fake()->randomElement(['midnight', 'aurora', 'pearl', 'forest']),
            'accent_color' => '#7C6CFF',
            'views_count' => 0,
        ];
    }
}
