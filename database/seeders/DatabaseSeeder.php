<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Profile;
use App\Models\Experience;
use App\Models\Education;
use App\Models\Skill;
use App\Models\Certification;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Admin user (email: vikash.admin@example.com, password: password)
        User::updateOrCreate(
            ['email' => 'vikash.admin@example.com'],
            [
                'name' => 'Vikash Kumar (Admin)',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // Main profile
        $profile = Profile::updateOrCreate(
            ['email' => 'vikashkumarbth381@gmail.com'],
            [
                'name' => 'Vikash Kumar',
                'title' => 'Laravel Developer | PHP Developer',
                'location' => 'New Delhi, India',
                'phone' => '+91 95239 19654',
                'linkedin' => 'https://linkedin.com/in/vikash-kumar-computer-science',
                'github' => 'https://github.com/Vikashgupta95239',
                'summary' => 'Dedicated Laravel Developer with 2+ years of experience building scalable web applications, CMS solutions, and secure government/enterprise projects aligned with GIGW and DBIM 3.0.',
                'about' => 'Laravel Developer with hands-on experience delivering government and enterprise websites, REST API integrations, and backend CMS modules. Comfortable owning the full lifecycle from requirements to deployment, resolving audit issues, and collaborating directly with clients and cross-functional teams.',
            ]
        );

        // Experiences
        Experience::truncate();
        Experience::create([
            'role' => 'PHP Developer',
            'company' => 'ABM Knowledgeware Ltd',
            'location' => 'India',
            'start_date' => '2026-01-02',
            'end_date' => null,
            'is_current' => true,
            'description' => "- Working as a PHP Developer on web-based applications.\n- Backend development, bug fixing, and feature enhancements.\n- Collaborating with team members to deliver scalable and maintainable solutions.",
            'display_order' => 1,
        ]);

        Experience::create([
            'role' => 'Jr. PHP / Laravel Developer',
            'company' => 'Silver Touch Technologies Ltd.',
            'location' => 'New Delhi, India',
            'start_date' => '2024-01-01',
            'end_date' => '2025-12-31',
            'is_current' => false,
            'description' => "- Completed 6 months of professional training in PHP and Laravel.\n- Contributed to government website development in compliance with GIGW and DBIM 3.0.\n- Worked at client locations (including ministries) on requirements, meetings, and deployments.\n- Developed and optimized backend CMS modules and resolved issues from accessibility, STQC, and security audits.\n- Integrated APIs with government platforms and third-party services.",
            'display_order' => 2,
        ]);

        Experience::create([
            'role' => 'Web Development Intern',
            'company' => 'iNeuron Intelligence Pvt Ltd',
            'location' => 'Bangalore, India',
            'start_date' => '2023-07-01',
            'end_date' => '2023-12-31',
            'is_current' => false,
            'description' => "- Assisted in developing user-friendly UI components.\n- Supported the team with bug fixes, maintenance, and minor feature updates.",
            'display_order' => 3,
        ]);

        // Education
        Education::truncate();
        Education::create([
            'degree' => 'B.Tech – Computer Science Engineering',
            'institution' => 'Sagar Group of Institutions',
            'location' => 'Bhopal, India',
            'start_date' => '2020-07-01',
            'end_date' => '2024-06-30',
            'score_label' => 'CGPA',
            'score_value' => '8.33',
            'display_order' => 1,
        ]);

        Education::create([
            'degree' => 'Intermediate',
            'institution' => 'MJK College Bettiah',
            'location' => 'Bettiah, India',
            'start_date' => '2018-06-01',
            'end_date' => '2020-05-31',
            'score_label' => 'Percentage',
            'score_value' => '76.20%',
            'display_order' => 2,
        ]);

        Education::create([
            'degree' => 'Class X',
            'institution' => 'Alok Bharati Bettiah',
            'location' => 'Bettiah, India',
            'start_date' => '2017-06-01',
            'end_date' => '2018-06-30',
            'score_label' => 'Percentage',
            'score_value' => '75.80%',
            'display_order' => 3,
        ]);

        // Skills
        Skill::truncate();
        $skills = [
            ['name' => 'PHP', 'category' => 'Backend'],
            ['name' => 'Laravel', 'category' => 'Backend'],
            ['name' => 'CakePHP', 'category' => 'Backend'],
            ['name' => 'MySQL', 'category' => 'Database'],
            ['name' => 'JavaScript', 'category' => 'Frontend'],
            ['name' => 'HTML', 'category' => 'Frontend'],
            ['name' => 'CSS', 'category' => 'Frontend'],
            ['name' => 'Bootstrap', 'category' => 'Frontend'],
            ['name' => 'jQuery', 'category' => 'Frontend'],
            ['name' => 'AJAX', 'category' => 'Frontend'],
            ['name' => 'Git', 'category' => 'Tools'],
            ['name' => 'Problem-Solving', 'category' => 'Soft Skill'],
            ['name' => 'Team Collaboration', 'category' => 'Soft Skill'],
            ['name' => 'Adaptability', 'category' => 'Soft Skill'],
        ];
        foreach ($skills as $index => $skill) {
            Skill::create([
                'name' => $skill['name'],
                'category' => $skill['category'],
                'display_order' => $index + 1,
            ]);
        }

        // Certifications
        Certification::truncate();
        $certs = [
            [
                'title' => 'Full Stack Web Development',
                'provider' => 'Internshala',
                'link' => null,
            ],
            [
                'title' => 'The SQL Programming Essentials Immersive Training',
                'provider' => 'Udemy',
                'link' => null,
            ],
            [
                'title' => 'Master Laravel 2025: From Zero to Pro with Hands-On Projects',
                'provider' => 'Udemy',
                'link' => null,
            ],
            [
                'title' => 'Data Structures and Algorithms (C++)',
                'provider' => 'iNeuron Intelligence Pvt. Ltd.',
                'link' => null,
            ],
            [
                'title' => 'Master Prompt Strategies to Communicate with AI',
                'provider' => 'Udemy',
                'link' => null,
            ],
            [
                'title' => 'Master ChatGPT to Enhance Creativity and Productivity',
                'provider' => 'Udemy',
                'link' => null,
            ],
        ];
        foreach ($certs as $index => $cert) {
            Certification::create([
                'title' => $cert['title'],
                'provider' => $cert['provider'],
                'link' => $cert['link'],
                'display_order' => $index + 1,
            ]);
        }
    }
}
