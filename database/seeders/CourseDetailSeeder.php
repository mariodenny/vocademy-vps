<?php

namespace Database\Seeders;

use App\Models\CourseDetail;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class CourseDetailSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now('Asia/Jakarta');

        $data = [
            [
                'course_id' => 1,
                'title' => 'Laravel Introduction - Persiapan',
                'description' => 'Hari ini kita akan persiapan Laravel dulu.',
                'video_url' => 'https://youtu.be/oHJ-AdH18E8',
                'order' => 1,
                'duration' => '03:45',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'course_id' => 1,
                'title' => 'Laravel Installation with Composer',
                'description' => 'Kita install Laravel dengan bantuan Composer.',
                'video_url' => 'https://youtu.be/oHJ-AdH18E8',
                'order' => 2,
                'duration' => '02:48',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'course_id' => 2,
                'title' => 'Pengenalan Kimia Dasar',
                'description' => 'Mempelajari konsep dasar seperti atom dan molekul.',
                'video_url' => 'https://youtu.be/oHJ-AdH18E8',
                'order' => 1,
                'duration' => '04:10',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'course_id' => 3,
                'title' => 'Apa itu AI?',
                'description' => 'Memahami konsep Artificial Intelligence dengan sederhana.',
                'video_url' => 'https://youtu.be/oHJ-AdH18E8',
                'order' => 1,
                'duration' => '05:00',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'course_id' => 4,
                'title' => 'Aljabar Linear untuk Data Science',
                'description' => 'Belajar vektor, matriks, dan transformasi.',
                'video_url' => 'https://youtu.be/oHJ-AdH18E8',
                'order' => 1,
                'duration' => '06:30',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'course_id' => 5,
                'title' => 'Dasar Fisika Kuantum',
                'description' => 'Pengenalan partikel dan probabilitas.',
                'video_url' => 'https://youtu.be/oHJ-AdH18E8',
                'order' => 1,
                'duration' => '04:55',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'course_id' => 6,
                'title' => 'Sistem Tubuh Manusia',
                'description' => 'Belajar anatomi dan fungsi organ tubuh.',
                'video_url' => 'https://youtu.be/oHJ-AdH18E8',
                'order' => 1,
                'duration' => '03:20',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'course_id' => 7,
                'title' => 'Dasar-Dasar Python',
                'description' => 'Sintaks dasar, variabel, dan struktur kontrol.',
                'video_url' => 'https://youtu.be/oHJ-AdH18E8',
                'order' => 1,
                'duration' => '05:40',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'course_id' => 8,
                'title' => 'Analisis Data dengan Pandas',
                'description' => 'Manipulasi dan visualisasi data dengan Pandas.',
                'video_url' => 'https://youtu.be/oHJ-AdH18E8',
                'order' => 1,
                'duration' => '04:25',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'course_id' => 9,
                'title' => 'Training Model Sederhana',
                'description' => 'Latih model ML menggunakan dataset kecil.',
                'video_url' => 'https://youtu.be/oHJ-AdH18E8',
                'order' => 1,
                'duration' => '06:10',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        CourseDetail::insert($data);
    }
}
