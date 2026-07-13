<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'name',
        'headline',
        'tagline',
        'story',
        'approach',
        'email',
        'location',
        'availability',
        'avatar_url',
        'social_links',
        'experience',
        'tech_stack',
    ];

    protected function casts(): array
    {
        return [
            'social_links' => 'array',
            'experience' => 'array',
            'tech_stack' => 'array',
        ];
    }

    public static function main(): self
    {
        return self::query()->firstOrCreate([], [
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
    }
}
