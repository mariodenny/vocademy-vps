<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'name' => 'mentor',
                'description' => 'Mentoring and teaching in Vocademy'
            ],
            [
                'name' => 'learner',
                'description' => 'Learner in vocademy'
            ]
        ];

        foreach ($data as $value) {
            Role::insert($value);
        }
    }
}
