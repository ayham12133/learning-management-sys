<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Web Development',
                'description' => 'Learn modern web development technologies and frameworks',
                'color' => '#007bff',
                'sort_order' => 1,
            ],
            [
                'name' => 'Mobile Development',
                'description' => 'Build mobile applications for iOS and Android',
                'color' => '#28a745',
                'sort_order' => 2,
            ],
            [
                'name' => 'Data Science',
                'description' => 'Master data analysis, machine learning, and AI',
                'color' => '#ffc107',
                'sort_order' => 3,
            ],
            [
                'name' => 'Design',
                'description' => 'Learn UI/UX design, graphic design, and digital art',
                'color' => '#dc3545',
                'sort_order' => 4,
            ],
            [
                'name' => 'Marketing',
                'description' => 'Digital marketing, SEO, and social media strategies',
                'color' => '#6f42c1',
                'sort_order' => 5,
            ],
            [
                'name' => 'Business',
                'description' => 'Entrepreneurship, management, and business skills',
                'color' => '#fd7e14',
                'sort_order' => 6,
            ],
            [
                'name' => 'Photography',
                'description' => 'Learn photography techniques and photo editing',
                'color' => '#20c997',
                'sort_order' => 7,
            ],
            [
                'name' => 'Music',
                'description' => 'Music production, instruments, and audio engineering',
                'color' => '#e83e8c',
                'sort_order' => 8,
            ],
        ];

        foreach ($categories as $categoryData) {
            Category::create($categoryData);
        }
    }
}
