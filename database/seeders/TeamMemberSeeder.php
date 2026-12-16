<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            [
                'name' => 'Muhammad Bilal',
                'slug' => 'muhammad-bilal',
                'role' => 'Founder & Lead Software Architect',
                'department' => 'Leadership',
                'bio' => 'Leads enterprise ERP architecture, relational database design, and custom business automation systems for growing organizations.',
                'skills' => ['System Architecture', 'Laravel', 'MySQL', 'ERP Design'],
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Hamza Tariq',
                'slug' => 'hamza-tariq',
                'role' => 'Senior Full-Stack Developer',
                'department' => 'Engineering',
                'bio' => 'Specializes in high-performance web applications, multi-branch inventory portals, and clean REST API integrations.',
                'skills' => ['Laravel', 'Vue / Alpine', 'REST APIs', 'PostgreSQL'],
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Ayesha Siddiqui',
                'slug' => 'ayesha-siddiqui',
                'role' => 'UI/UX & Product Designer',
                'department' => 'Design',
                'bio' => 'Crafts intuitive dashboards, responsive interfaces, and accessible user journeys that make daily operations effortless.',
                'skills' => ['UI/UX Design', 'Figma', 'Design Systems', 'Responsive Web'],
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Usman Raza',
                'slug' => 'usman-raza',
                'role' => 'Mobile & Frontend Developer',
                'department' => 'Engineering',
                'bio' => 'Builds fast cross-platform mobile apps for order bookers, field teams, and real-time business tracking.',
                'skills' => ['Flutter', 'React', 'TypeScript', 'Mobile UI'],
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($members as $member) {
            $member['show_details'] = true;
            TeamMember::query()->updateOrCreate(
                ['slug' => $member['slug']],
                $member
            );
        }
    }
}
