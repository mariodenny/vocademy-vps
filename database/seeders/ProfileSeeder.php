<?php

namespace Database\Seeders;

use App\Models\Profile;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'user_id' => 1,
                'role_id' => 1,
                'first_name' => 'Denny',
                'last_name' => 'Mario',
                'headline' => 'Being me is a lovely word',
                'description' => 'Backend Developer, Coding teacher. Love to share everything',
                'website_link' => 'www.mywebsite.com',
                'linkedin_link' => 'www.linkedin.com',
                'instagram_link' => 'www.instagram.com',
                'facebook_link' => 'www.facebook.com',
                'created_at' => now('Asia/Jakarta'),
                'updated_at' => now('Asia/Jakarta'),
            ],
            [
                'user_id' => 2,
                'role_id' => 2,
                'first_name' => 'Dewi',
                'last_name' => 'Masitoh',
                'headline' => 'Lorem ipsum dolor sit amet',
                'description' => 'Lorem ipsum dolor sit amet',
                'website_link' => 'www.mywebsite.com',
                'linkedin_link' => 'www.linkedin.com',
                'instagram_link' => 'www.instagram.com',
                'facebook_link' => 'www.facebook.com',
                'created_at' => now('Asia/Jakarta'),
                'updated_at' => now('Asia/Jakarta'),
            ],
        ];

        foreach ($data as $val) {
            Profile::insert($val);
        }
    }
}
