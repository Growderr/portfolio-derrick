<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate([
            'email' => 'admin@example.com',
        ], [
            'name' => 'Admin Derrick',
            'password' => 'password123',
        ]);

        collect([
            ['name' => 'Laravel', 'category' => 'Backend', 'proficiency' => 92, 'icon' => 'LV', 'sort_order' => 1],
            ['name' => 'Tailwind CSS', 'category' => 'Frontend', 'proficiency' => 88, 'icon' => 'TW', 'sort_order' => 2],
            ['name' => 'Livewire', 'category' => 'Full Stack', 'proficiency' => 84, 'icon' => 'LW', 'sort_order' => 3],
            ['name' => 'MySQL', 'category' => 'Database', 'proficiency' => 86, 'icon' => 'DB', 'sort_order' => 4],
            ['name' => 'JavaScript', 'category' => 'Frontend', 'proficiency' => 82, 'icon' => 'JS', 'sort_order' => 5],
            ['name' => 'Git', 'category' => 'Workflow', 'proficiency' => 80, 'icon' => 'GT', 'sort_order' => 6],
        ])->each(fn (array $skill) => Skill::updateOrCreate(['name' => $skill['name']], $skill));

        collect([
            [
                'title' => 'Dashboard Portfolio Admin',
                'slug' => 'dashboard-portfolio-admin',
                'description' => 'Dashboard Laravel untuk mengelola konten portfolio, mulai dari skill, project, hingga pesan contact.',
                'tech_stack' => ['Laravel', 'Blade', 'Tailwind CSS', 'SQLite'],
                'demo_url' => 'https://example.com',
                'repo_url' => 'https://github.com/example/portfolio-admin',
                'image_url' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=900&q=80',
                'sort_order' => 1,
            ],
            [
                'title' => 'Website Company Profile',
                'slug' => 'website-company-profile',
                'description' => 'Website profil bisnis dengan halaman layanan, showcase project, dan form inquiry untuk calon klien.',
                'tech_stack' => ['Laravel', 'Tailwind CSS', 'MySQL'],
                'demo_url' => 'https://example.com',
                'repo_url' => 'https://github.com/example/company-profile',
                'image_url' => 'https://images.unsplash.com/photo-1551434678-e076c223a692?auto=format&fit=crop&w=900&q=80',
                'sort_order' => 2,
            ],
            [
                'title' => 'Aplikasi Manajemen Tugas',
                'slug' => 'aplikasi-manajemen-tugas',
                'description' => 'Aplikasi web untuk mencatat, memprioritaskan, dan memantau progress pekerjaan tim secara sederhana.',
                'tech_stack' => ['Laravel', 'Livewire', 'Tailwind CSS'],
                'demo_url' => 'https://example.com',
                'repo_url' => 'https://github.com/example/task-manager',
                'image_url' => 'https://images.unsplash.com/photo-1611224923853-80b023f02d71?auto=format&fit=crop&w=900&q=80',
                'sort_order' => 3,
            ],
        ])->each(fn (array $project) => Project::updateOrCreate(['slug' => $project['slug']], $project));
    }
}
