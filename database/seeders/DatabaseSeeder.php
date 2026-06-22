<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database master tables safely.
     */
    public function run(): void
    {
        // Disable foreign key constraints to prevent truncation errors
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Clear active target tables completely
        User::truncate();
        DB::table('class_teachers')->truncate();
        DB::table('students')->truncate();
        DB::table('results')->truncate();

        // Re-enable key constraints back to normal safety operations
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Create Master System Admin Root Account
        User::create([
            'name'           => 'Saraswati Admin',
            'email'          => 'saraswatiedu@gmail.com',
            'password'       => Hash::make('saraswati@12'),
            'plain_password' => 'saraswati@12',
            'role'           => 'admin',
        ]);

        // Call Custom Seed Sub-Modules
        $this->call([
            UserSeeder::class,
            ClassTeacherSeeder::class, // ← Technical & General Teacher allocations go inside this file
            StudentSeeder::class,
            GeneralStudentSeeder::class,
            ParentPhoneSeeder::class,
        ]);
    }
}
