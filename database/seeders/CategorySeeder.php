<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'name' => 'Tech and Science',
                'description' => 'Learning about technology and science'
            ],
            [
                'name' => 'Chemistry',
                'description' => 'Learning the basics and advances of chemistry'
            ],
            [
                'name' => 'Artificial Intelligence',
                'description' => 'Understanding AI concepts and applications'
            ],
            [
                'name' => 'Mathematics',
                'description' => 'Explore mathematical theory and problem-solving'
            ],
            [
                'name' => 'Physics',
                'description' => 'Learn about physical laws and phenomena'
            ],
            [
                'name' => 'Biology',
                'description' => 'Study of living organisms and life processes'
            ],
            [
                'name' => 'Computer Science',
                'description' => 'Topics on programming, algorithms, and systems'
            ],
            [
                'name' => 'Data Science',
                'description' => 'Learn how to analyze and interpret complex data'
            ],
            [
                'name' => 'Machine Learning',
                'description' => 'Subset of AI focusing on learning from data'
            ],
            [
                'name' => 'Web Development',
                'description' => 'Frontend and backend web technologies'
            ],
        ];

        foreach ($data as $value) {
            Category::insert($value);
        }
    }
}
