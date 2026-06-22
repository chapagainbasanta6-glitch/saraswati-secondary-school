<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ClassTeacherSeeder extends Seeder
{
    /**
     * Distribute specific technical stream assignments and randomized general grade profiles.
     */
    public function run(): void
    {
        // ─── 1. FIXED SPECIFIC TECHNICAL CLASS TEACHERS (9-12) ───

        $technicalTeachers = [
            [
                'name'  => 'Prakash Pokharel',
                'email' => 'prakash@school.edu.np',
                'pass'  => 'prakash123',
                'class' => ['Class 9 (Technical)']
            ],
            [
                'name'  => 'Sanjay Chettri',
                'email' => 'sanjay@school.edu.np',
                'pass'  => 'sanjay123',
                'class' => ['Class 10 (Technical)']
            ],
            [
                'name'  => 'Dipak Bhattrai',
                'email' => 'dipak@school.edu.np',
                'pass'  => 'dipak123',
                'class' => ['Class 11 (Technical)']
            ],
            [
                'name'  => 'Tika Dahal',
                'email' => 'tika@school.edu.np',
                'pass'  => 'tika123',
                'class' => ['Class 12 (Technical)']
            ],
        ];

        foreach ($technicalTeachers as $tech) {
            User::create([
                'name'             => $tech['name'],
                'email'            => $tech['email'],
                'password'         => Hash::make($tech['pass']),
                'plain_password'   => $tech['pass'],
                'role'             => 'teacher',
                'assigned_classes' => $tech['class'],
            ]);
        }


        // ─── 2. RANDOM GENERAL CLASS TEACHERS POOL (Nursery, KG, 1 to 12) ───

        $generalClassesPool = [
            'Nursery', 'KG', 'Class 1', 'Class 2', 'Class 3', 'Class 4',
            'Class 5', 'Class 6', 'Class 7', 'Class 8', 'Class 9',
            'Class 10', 'Class 11', 'Class 12'
        ];

        $generalTeachers = [
            ['name' => 'Hari Prasad', 'email' => 'hari@school.edu.np'],
            ['name' => 'Gita Sharma', 'email' => 'gita@school.edu.np'],
            ['name' => 'Ramesh Thapa', 'email' => 'ramesh@school.edu.np'],
            ['name' => 'Sita Shrestha', 'email' => 'sita@school.edu.np'],
            ['name' => 'Binod Rai', 'email' => 'binod@school.edu.np'],
        ];

        foreach ($generalTeachers as $teacherData) {
            // Pick 2 non-duplicate random general classes from the pool array
            $randomKeys = array_rand($generalClassesPool, 2);
            $randomAssignedClasses = [
                $generalClassesPool[$randomKeys[0]],
                $generalClassesPool[$randomKeys[1]]
            ];

            User::create([
                'name'             => $teacherData['name'],
                'email'            => $teacherData['email'],
                'password'         => Hash::make('teacher123'),
                'plain_password'   => 'teacher123',
                'role'             => 'teacher',
                'assigned_classes' => $randomAssignedClasses,
            ]);
        }
    }
}
