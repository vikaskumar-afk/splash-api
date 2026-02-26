<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['name' => 'Student', 'slug' => 'student'],
            ['name' => 'Teacher', 'slug' => 'teacher'],
            ['name' => 'Child', 'slug' => 'child'],
            ['name' => 'Coach', 'slug' => 'coach'],
        ];

        foreach ($roles as $role) {
            \App\Models\CustomerRole::updateOrCreate(['slug' => $role['slug']], $role);
        }
    }
}
