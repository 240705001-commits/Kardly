<?php

namespace Database\Factories;

use App\Models\Profile;
use App\Models\ProfileLink;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProfileLink>
 */
class ProfileLinkFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'profile_id' => Profile::factory(),
            'label' => fake()->randomElement(['Instagram', 'LinkedIn', 'Portfolio', 'Website', 'YouTube']),
            'url' => fake()->url(),
            'icon' => fake()->randomElement(['instagram', 'linkedin', 'globe', 'youtube', 'link-2']),
            'position' => 0,
            'is_visible' => true,
        ];
    }
}
