<?php

namespace Database\Factories;

use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<TeamMember>
 */
class TeamMemberFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->name();

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.$this->faker->unique()->numberBetween(100, 999),
            'role' => $this->faker->randomElement([
                'Senior Full Stack Developer',
                'Lead Laravel Engineer',
                'UI/UX Designer',
                'Mobile App Developer',
            ]),
            'department' => $this->faker->randomElement(['Engineering', 'Design', 'Leadership']),
            'bio' => $this->faker->sentence(18),
            'image' => null,
            'show_details' => true,
            'skills' => ['Laravel', 'MySQL', 'REST APIs'],
            'email' => $this->faker->safeEmail(),
            'linkedin_url' => null,
            'github_url' => null,
            'portfolio_url' => null,
            'is_featured' => true,
            'is_published' => true,
            'sort_order' => 1,
        ];
    }
}
