<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now('Asia/Jakarta');

        $data = [
            [
                'category_id' => 1,
                'title' => 'Laravel from beginner to master',
                'description' => 'Learn Laravel in a precious way. This course will help you understand Laravel faster.',
                'price' => 2000000,
                'thumbnail_url' => 'https://www.angon.co.id/wp-content/uploads/2023/10/1686539179-2048x1024.png',
                'level' => 'beginner',
                'mentor_id' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'category_id' => 2,
                'title' => 'Basic Chemistry',
                'description' => 'Understand atoms, molecules, and chemical reactions.',
                'price' => 1500000,
                'thumbnail_url' => 'https://via.placeholder.com/150x100.png?text=Chemistry',
                'level' => 'beginner',
                'mentor_id' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'category_id' => 3,
                'title' => 'AI for Everyone',
                'description' => 'Intro to artificial intelligence for non-tech background.',
                'price' => 1800000,
                'thumbnail_url' => 'https://via.placeholder.com/150x100.png?text=AI',
                'level' => 'beginner',
                'mentor_id' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'category_id' => 4,
                'title' => 'Mathematics for Data Science',
                'description' => 'Linear algebra and calculus for data practitioners.',
                'price' => 1700000,
                'thumbnail_url' => 'https://via.placeholder.com/150x100.png?text=Math',
                'level' => 'intermediate',
                'mentor_id' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'category_id' => 5,
                'title' => 'Quantum Physics Basics',
                'description' => 'Explore the fundamentals of quantum theory.',
                'price' => 2000000,
                'thumbnail_url' => 'https://via.placeholder.com/150x100.png?text=Physics',
                'level' => 'advanced',
                'mentor_id' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'category_id' => 6,
                'title' => 'Human Biology 101',
                'description' => 'An introduction to the human body and its systems.',
                'price' => 1600000,
                'thumbnail_url' => 'https://via.placeholder.com/150x100.png?text=Biology',
                'level' => 'beginner',
                'mentor_id' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'category_id' => 7,
                'title' => 'Introduction to Programming',
                'description' => 'Learn programming with Python step by step.',
                'price' => 1900000,
                'thumbnail_url' => 'https://via.placeholder.com/150x100.png?text=CS',
                'level' => 'beginner',
                'mentor_id' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'category_id' => 8,
                'title' => 'Data Analysis with Python',
                'description' => 'Learn how to analyze data using Pandas and Matplotlib.',
                'price' => 2100000,
                'thumbnail_url' => 'https://via.placeholder.com/150x100.png?text=DataScience',
                'level' => 'intermediate',
                'mentor_id' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'category_id' => 9,
                'title' => 'Machine Learning Crash Course',
                'description' => 'Fast-track your ML skills with real projects.',
                'price' => 2300000,
                'thumbnail_url' => 'https://via.placeholder.com/150x100.png?text=ML',
                'level' => 'intermediate',
                'mentor_id' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'category_id' => 10,
                'title' => 'Fullstack Web Development',
                'description' => 'Learn both frontend and backend with Laravel and Vue.',
                'price' => 2500000,
                'thumbnail_url' => 'https://via.placeholder.com/150x100.png?text=WebDev',
                'level' => 'advanced',
                'mentor_id' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        Course::insert($data);
    }
}
