<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class GeneralStudentSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $defaultPassword = Hash::make('student@123');

        // Pools of common Nepali names to generate randomized, natural-sounding student rosters
        $firstNames = [
            'Aayush', 'Aman', 'Anish', 'Bikram', 'Deepak', 'Dinesh', 'Ganesh', 'Hari', 'Kiran', 'Manish',
            'Niranjan', 'Prakash', 'Prabhat', 'Rohan', 'Ramesh', 'Sanjay', 'Suman', 'Suresh', 'Sandeep', 'Umesh',
            'Aarati', 'Bishnu', 'Chanda', 'Deepa', 'Gita', 'Ishwori', 'Jyoti', 'Kriti', 'Laxmi', 'Manisha',
            'Nirmala', 'Pooja', 'Pramila', 'Rupa', 'Saraswati', 'Sita', 'Sanjana', 'Sabita', 'Tulasa', 'Yashoda'
        ];

        $lastNames = [
            'Adhikari', 'Acharya', 'Basnet', 'Bhattarai', 'Bhandari', 'Chhetri', 'Dahal', 'Devkota', 'Gautam', 'Ghimire',
            'Joshi', 'Karki', 'Khatiwada', 'Koirala', 'Lamsal', 'Magar', 'Maharjan', 'Mainali', 'Marasini', 'Nepal',
            'Neupane', 'Oli', 'Pant', 'Panta', 'Paudel', 'Poudel', 'Pokharel', 'Pradhan', 'Rai', 'Regmi',
            'Rijal', 'Shrestha', 'Sharma', 'Subedi', 'Tamang', 'Thapa', 'Timilsina', 'Upreti', 'Wagle', 'Yadav'
        ];

        $classes = [
            'Nursery' => [],
            'KG'      => [],
            '1'       => [],
            '2'       => [],
            '3'       => [],
            '4'       => [],
            '5'       => [],
            '6'       => [],
            '7'       => [],
            '8'       => [],
            '11g'     => [], // Will strip 'g' to become '11'
            '12g'     => [], // Will strip 'g' to become '12'
        ];

        // Fill each empty array with 15 unique randomly composed students
        foreach ($classes as $classKey => $emptyArray) {
            $generatedNames = [];
            while (count($generatedNames) < 15) {
                $randomName = $firstNames[array_rand($firstNames)] . ' ' . $lastNames[array_rand($lastNames)];
                if (!in_array($randomName, $generatedNames)) {
                    $generatedNames[] = $randomName;
                }
            }
            $classes[$classKey] = $generatedNames;
        }

        $rows = [];

        foreach ($classes as $classKey => $names) {
            $cleanClass = rtrim($classKey, 'g');
            $stream     = 'general';

            foreach ($names as $i => $name) {
                if (empty(trim($name))) continue;

                $cleanEmailName = preg_replace('/[^a-zA-Z0-9]/', '', strtolower($name));

                // REMOVED: 'parent_phone', 'callmebot_apikey', and 'whatsapp_status' to match users schema
                $rows[] = [
                    'name'              => $name,
                    'email'             => $cleanEmailName . '.' . $i . '@' . strtolower(str_replace(' ', '', $cleanClass)) . '.general.com',
                    'password'          => $defaultPassword,
                    'plain_password'    => 'student@123',
                    'role'              => 'student',
                    'class'             => $cleanClass,
                    'roll_no'           => $i + 1,
                    'stream'            => $stream,
                    'subject'           => null,
                    'parent_phone'      => '9841' . rand(111111, 999999), // <-- Add this line back!
                    'email_verified_at' => null,
                    'remember_token'    => null,
                    'created_at'        => $now,
                    'updated_at'        => $now,
                ];
            }
        }

        // Fast chunk insert to keep operations smooth
        foreach (array_chunk($rows, 60) as $chunk) {
            DB::table('users')->insert($chunk);
        }

        $this->command->info('✅ General students seeded successfully: ' . count($rows) . ' records across all standard grades.');
    }
}
