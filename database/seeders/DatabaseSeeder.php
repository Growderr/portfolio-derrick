<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\Certificate;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Profile;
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

        Skill::whereIn('name', ['Livewire', 'Laravel', 'MySQL', 'Git', 'Blade Template', 'Tailwind CSS', 'JavaScript', 'Laravel Blade', 'UI/UX Design'])->delete();

        collect([
            ['name' => 'Figma', 'category' => 'Design', 'proficiency' => 78, 'icon' => 'FG', 'sort_order' => 1],
            ['name' => 'HTML', 'category' => 'Front-End', 'proficiency' => 78, 'icon' => 'HT', 'sort_order' => 2],
            ['name' => 'CSS', 'category' => 'Front-End', 'proficiency' => 76, 'icon' => 'CS', 'sort_order' => 3],
        ])->each(fn (array $skill) => Skill::updateOrCreate(['name' => $skill['name']], $skill));

        collect([
            [
                'title' => 'Dengan Industri',
                'slug' => 'dashboard-portfolio-admin',
                'category' => 'Dokumentasi PLK',
                'summary' => 'Dokumentasi kegiatan PLK bersama industri, mulai dari pengenalan lingkungan kerja, pembelajaran, hingga pengalaman praktik langsung.',
                'description' => 'Project dokumentasi PLK yang berisi kegiatan bersama industri, proses belajar di lingkungan kerja, dan pengalaman yang didapat selama praktik.',
                'role' => 'Front-End UI/UX',
                'client' => 'Personal',
                'year' => '2026',
                'status' => 'Published',
                'tech_stack' => ['Figma', 'HTML', 'CSS'],
                'demo_url' => 'https://example.com',
                'repo_url' => 'https://github.com/example/portfolio-admin',
                'image_url' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=900&q=80',
                'sort_order' => 1,
            ],
            [
                'title' => 'Presentasi PLK Di Sekolah',
                'slug' => 'website-company-profile',
                'category' => 'Kegiatan Sekolah',
                'summary' => 'Dokumentasi presentasi hasil PLK di sekolah, berisi penyampaian pengalaman, kegiatan, dan pembelajaran selama praktik.',
                'description' => 'Project dokumentasi presentasi PLK di sekolah yang menjelaskan pengalaman selama praktik, kegiatan bersama industri, dan ilmu yang didapat untuk dibagikan kepada guru serta teman-teman.',
                'role' => 'Front-End UI/UX',
                'client' => 'School Project',
                'year' => '2025',
                'status' => 'Published',
                'tech_stack' => ['Figma', 'HTML', 'CSS'],
                'demo_url' => 'https://example.com',
                'repo_url' => 'https://github.com/example/company-profile',
                'image_url' => 'https://images.unsplash.com/photo-1551434678-e076c223a692?auto=format&fit=crop&w=900&q=80',
                'sort_order' => 2,
            ],
            [
                'title' => 'Aplikasi Manajemen Tugas',
                'slug' => 'aplikasi-manajemen-tugas',
                'category' => 'Productivity',
                'summary' => 'Aplikasi pencatatan tugas dengan tampilan sederhana dan mudah dibaca.',
                'description' => 'Project aplikasi web untuk mencatat, memprioritaskan, dan memantau progress tugas secara sederhana.',
                'role' => 'Front-End UI/UX',
                'client' => 'School Project',
                'year' => '2025',
                'status' => 'Published',
                'tech_stack' => ['Figma', 'HTML', 'CSS'],
                'demo_url' => 'https://example.com',
                'repo_url' => 'https://github.com/example/task-manager',
                'image_url' => 'https://images.unsplash.com/photo-1611224923853-80b023f02d71?auto=format&fit=crop&w=900&q=80',
                'sort_order' => 3,
            ],
        ])->each(fn (array $project) => Project::updateOrCreate(['slug' => $project['slug']], $project));

        $portfolioProject = Project::where('slug', 'dashboard-portfolio-admin')->first();

        if ($portfolioProject) {
            collect([
                [
                    'image_url' => 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=900&q=80',
                    'caption' => 'Dokumentasi suasana diskusi dan pencatatan kebutuhan project saat PLK.',
                    'sort_order' => 1,
                ],
                [
                    'image_url' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=900&q=80',
                    'caption' => 'Latihan merapikan tampilan halaman agar lebih mudah dipahami.',
                    'sort_order' => 2,
                ],
                [
                    'image_url' => 'https://images.unsplash.com/photo-1551434678-e076c223a692?auto=format&fit=crop&w=900&q=80',
                    'caption' => 'Dokumentasi proses mencoba fitur dashboard admin portfolio.',
                    'sort_order' => 3,
                ],
            ])->each(fn (array $image) => ProjectImage::updateOrCreate([
                'project_id' => $portfolioProject->id,
                'image_url' => $image['image_url'],
            ], $image));
        }

        Profile::query()->updateOrCreate(['id' => 1], [
            'name' => 'Derrick Adilla Rahman',
            'headline' => 'Pelajar SMKN 2 Banjarmasin jurusan Pengembangan Perangkat Lunak dan Gim yang berfokus pada Front-End dan UI/UX.',
            'tagline' => 'Saya membuat tampilan web yang rapi, sederhana, dan mudah dipahami.',
            'story' => 'Saya adalah pelajar dari SMKN 2 Banjarmasin jurusan Pengembangan Perangkat Lunak dan Gim. Saya memiliki minat di bidang Front-End dan UI/UX, terutama dalam membuat tampilan website yang bersih, responsif, dan nyaman digunakan.',
            'approach' => 'Dalam membuat tampilan, saya memperhatikan struktur halaman, warna, typography, jarak antar elemen, dan pengalaman pengguna agar website terlihat rapi serta mudah dipahami.',
            'email' => 'Derrickrahman36@gmail.com',
            'location' => 'Banjarmasin, Kalimantan Selatan, Indonesia',
            'availability' => 'Front-End UI/UX Enthusiast',
            'avatar_url' => '/storage/profile/6jOZJR3GVp3fFM1DpWqzUCJxvpw9kutsuUmBtKWZ.jpg',
            'social_links' => ['GitHub' => 'https://github.com/', 'LinkedIn' => 'https://linkedin.com/'],
            'experience' => [
                ['period' => '2024 - Sekarang', 'role' => 'Siswa PPLG', 'place' => 'SMKN 2 Banjarmasin', 'summary' => 'Mengerjakan project web sekolah, dokumentasi PLK, dan pengembangan tampilan portfolio.'],
                ['period' => '2023 - 2024', 'role' => 'Front-End UI/UX', 'place' => 'Project pribadi dan tugas sekolah', 'summary' => 'Membuat layout website, mengatur tampilan responsive, dan menyusun halaman agar lebih mudah digunakan.'],
            ],
            'tech_stack' => ['Figma', 'HTML', 'CSS'],
        ]);

        collect([
            ['title' => 'Front-End Web Certificate', 'issuer' => 'Online Learning', 'slug' => 'laravel-web-development-certificate', 'issued_at' => '2025-08-12', 'description' => 'Mengikuti materi front-end seperti struktur halaman, responsive layout, komponen UI, dan penggunaan styling modern.', 'image_url' => 'https://images.unsplash.com/photo-1523580846011-d3a5bc25702b?auto=format&fit=crop&w=900&q=80', 'sort_order' => 1],
            ['title' => 'Responsive UI Design Practice', 'issuer' => 'Design Workshop', 'slug' => 'responsive-ui-design-achievement', 'issued_at' => '2025-03-20', 'description' => 'Membuat layout responsive, mengatur whitespace, typography, dan tampilan mobile-first.', 'image_url' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=900&q=80', 'sort_order' => 2],
        ])->each(fn (array $certificate) => Certificate::updateOrCreate(['slug' => $certificate['slug']], $certificate));

        collect([
            [
                'title' => 'Membuat Portfolio yang Terasa Personal',
                'slug' => 'designing-a-portfolio-that-feels-personal',
                'excerpt' => 'Catatan singkat tentang membuat portfolio yang sederhana, hangat, dan tidak terlalu berlebihan.',
                'body' => "## Mulai dari kebutuhan\n\nPortfolio sebaiknya menampilkan informasi yang jelas dan sesuai dengan diri sendiri.\n\n## Tampilan yang tenang\n\nSaya memakai whitespace, warna lembut, dan animasi kecil supaya halaman terasa nyaman tanpa terlalu ramai.",
                'cover_url' => 'https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&w=900&q=80',
                'category' => 'Design',
                'tags' => ['Portfolio', 'UX'],
                'published_at' => now()->subDays(8),
                'is_published' => true,
                'sort_order' => 1,
            ],
        ])->each(fn (array $post) => BlogPost::updateOrCreate(['slug' => $post['slug']], $post));
    }
}
