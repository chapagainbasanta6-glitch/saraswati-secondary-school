<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        $teachers = [

            // ================= CLASS 9 =================

            [
                'name'=>'Yubraj Nepal',
                'email'=>'yubraj9@gmail.com',
                'password'=>Hash::make('yubraj@9'),
                'role'=>'teacher',
                'class'=>'9',
                'stream'=>'technical',
                'subject'=>'Mathematics',
            ],

            [
                'name'=>'Santosh Thakur',
                'email'=>'santosh9@gmail.com',
                'password'=>Hash::make('santosh@9'),
                'role'=>'teacher',
                'class'=>'9',
                'stream'=>'technical',
                'subject'=>'English',
            ],

            [
                'name'=>'Shiva Pranav Regmi',
                'email'=>'shiva9@gmail.com',
                'password'=>Hash::make('shiva@9'),
                'role'=>'teacher',
                'class'=>'9',
                'stream'=>'technical',
                'subject'=>'Nepali',
            ],

            [
                'name'=>'Deepak Bhattarai',
                'email'=>'deepak9@gmail.com',
                'password'=>Hash::make('deepak@9'),
                'role'=>'teacher',
                'class'=>'9',
                'stream'=>'technical',
                'subject'=>'Science',
            ],

            [
                'name'=>'Kulraj Poudel',
                'email'=>'kulraj9@gmail.com',
                'password'=>Hash::make('kulraj@9'),
                'role'=>'teacher',
                'class'=>'9',
                'stream'=>'technical',
                'subject'=>'Optional Mathematics',
            ],

            [
                'name'=>'Laxman Pandey',
                'email'=>'laxman9@gmail.com',
                'password'=>Hash::make('laxman@9'),
                'role'=>'teacher',
                'class'=>'9',
                'stream'=>'technical',
                'subject'=>'C Programming',
            ],

            [
                'name'=>'Aniel Gurung',
                'email'=>'aniel9@gmail.com',
                'password'=>Hash::make('aniel@9'),
                'role'=>'teacher',
                'class'=>'9',
                'stream'=>'technical',
                'subject'=>'Electro-System',
            ],

            [
                'name'=>'Sanjay Chettri',
                'email'=>'sanjay9@gmail.com',
                'password'=>Hash::make('sanjay@9'),
                'role'=>'teacher',
                'class'=>'9',
                'stream'=>'technical',
                'subject'=>'Computer Fundamentals & Applications',
            ],

            [
                'name'=>'Prakash Pokhrel',
                'email'=>'prakash9@gmail.com',
                'password'=>Hash::make('prakash@9'),
                'role'=>'teacher',
                'class'=>'9',
                'stream'=>'technical',
                'subject'=>'Website Design',
            ],

            // ================= CLASS 10 =================

            [
                'name'=>'Aniel Gurung',
                'email'=>'aniel10@gmail.com',
                'password'=>Hash::make('aniel@10'),
                'role'=>'teacher',
                'class'=>'10',
                'stream'=>'technical',
                'subject'=>'Mathematics',
            ],

            [
                'name'=>'Santosh Thakur',
                'email'=>'santosh10@gmail.com',
                'password'=>Hash::make('santosh@10'),
                'role'=>'teacher',
                'class'=>'10',
                'stream'=>'technical',
                'subject'=>'English',
            ],

            [
                'name'=>'Shiva Dhakal',
                'email'=>'shiva10@gmail.com',
                'password'=>Hash::make('shiva@10'),
                'role'=>'teacher',
                'class'=>'10',
                'stream'=>'technical',
                'subject'=>'Nepali',
            ],

            [
                'name'=>'Manoj Gajurel',
                'email'=>'manoj10@gmail.com',
                'password'=>Hash::make('manoj@10'),
                'role'=>'teacher',
                'class'=>'10',
                'stream'=>'technical',
                'subject'=>'Optional Mathematics',
            ],

            [
                'name'=>'Yogendra Acharya',
                'email'=>'yogendra10@gmail.com',
                'password'=>Hash::make('yogendra@10'),
                'role'=>'teacher',
                'class'=>'10',
                'stream'=>'technical',
                'subject'=>'Science',
            ],

            [
                'name'=>'Laxman Pandey',
                'email'=>'laxman10@gmail.com',
                'password'=>Hash::make('laxman@10'),
                'role'=>'teacher',
                'class'=>'10',
                'stream'=>'technical',
                'subject'=>'C++',
            ],

            [
                'name'=>'Prakash Pokhrel',
                'email'=>'prakash10@gmail.com',
                'password'=>Hash::make('prakash@10'),
                'role'=>'teacher',
                'class'=>'10',
                'stream'=>'technical',
                'subject'=>'DBMS',
            ],

            [
                'name'=>'Aniel Tech',
                'email'=>'anieltech10@gmail.com',
                'password'=>Hash::make('anieltech@10'),
                'role'=>'teacher',
                'class'=>'10',
                'stream'=>'technical',
                'subject'=>'mp',
            ],

            [
                'name'=>'Sanjay Chettri',
                'email'=>'sanjay10@gmail.com',
                'password'=>Hash::make('sanjay@10'),
                'role'=>'teacher',
                'class'=>'10',
                'stream'=>'technical',
                'subject'=>'Computer Hardware',
            ],
// ================= CLASS 11 =================

[
    'name'=>'Tika Dahal',
    'email'=>'tika11java@gmail.com',
    'password'=>Hash::make('tika@11java'),
    'role'=>'teacher',
    'class'=>'11',
    'stream'=>'technical',
    'subject'=>'Java Programming',
],

[
    'name'=>'Tika Dahal',
    'email'=>'tika11os@gmail.com',
    'password'=>Hash::make('tika@11os'),
    'role'=>'teacher',
    'class'=>'11',
    'stream'=>'technical',
    'subject'=>'Operating System',
],

[
    'name'=>'Santosh Thakur',
    'email'=>'santosh11@gmail.com',
    'password'=>Hash::make('santosh@11'),
    'role'=>'teacher',
    'class'=>'11',
    'stream'=>'technical',
    'subject'=>'English',
],

[
    'name'=>'Shiva Dhakal',
    'email'=>'shiva11@gmail.com',
    'password'=>Hash::make('shiva@11'),
    'role'=>'teacher',
    'class'=>'11',
    'stream'=>'technical',
    'subject'=>'Nepali',
],

[
    'name'=>'Deepak Bhattarai',
    'email'=>'deepak11@gmail.com',
    'password'=>Hash::make('deepak@11'),
    'role'=>'teacher',
    'class'=>'11',
    'stream'=>'technical',
    'subject'=>'Chemistry',
],

[
    'name'=>'Yogendra Acharya',
    'email'=>'yogendra11@gmail.com',
    'password'=>Hash::make('yogendra@11'),
    'role'=>'teacher',
    'class'=>'11',
    'stream'=>'technical',
    'subject'=>'Physics',
],

[
    'name'=>'Sumit Shah',
    'email'=>'sumit11coa@gmail.com',
    'password'=>Hash::make('sumit@11coa'),
    'role'=>'teacher',
    'class'=>'11',
    'stream'=>'technical',
    'subject'=>'Computer Organization & Architecture',
],

[
    'name'=>'Yubraj Nepal',
    'email'=>'yubraj11@gmail.com',
    'password'=>Hash::make('yubraj@11'),
    'role'=>'teacher',
    'class'=>'11',
    'stream'=>'technical',
    'subject'=>'Mathematics',
],

[
    'name'=>'Sumit Shah',
    'email'=>'sumit11web@gmail.com',
    'password'=>Hash::make('sumit@11web'),
    'role'=>'teacher',
    'class'=>'11',
    'stream'=>'technical',
    'subject'=>'Web & Mobile App Development',
],

// ================= CLASS 12 =================

[
    'name'=>'Tika Dahal',
    'email'=>'tika12@gmail.com',
    'password'=>Hash::make('tika@12'),
    'role'=>'teacher',
    'class'=>'12',
    'stream'=>'technical',
    'subject'=>'Visual Programming',
],

[
    'name'=>'Prakash Pokhrel',
    'email'=>'prakash12@gmail.com',
    'password'=>Hash::make('prakash@12'),
    'role'=>'teacher',
    'class'=>'12',
    'stream'=>'technical',
    'subject'=>'Computer Network',
],

[
    'name'=>'Sumit Shah',
    'email'=>'sumit12ct@gmail.com',
    'password'=>Hash::make('sumit@12ct'),
    'role'=>'teacher',
    'class'=>'12',
    'stream'=>'technical',
    'subject'=>'Contemporary Technology',
],

[
    'name'=>'Aniel Gurung',
    'email'=>'aniel12@gmail.com',
    'password'=>Hash::make('aniel@12'),
    'role'=>'teacher',
    'class'=>'12',
    'stream'=>'technical',
    'subject'=>'Software Engineering & Project',
],

[
    'name'=>'Santosh Thakur',
    'email'=>'santosh12@gmail.com',
    'password'=>Hash::make('santosh@12'),
    'role'=>'teacher',
    'class'=>'12',
    'stream'=>'technical',
    'subject'=>'English',
],

[
    'name'=>'Bimala Mishra',
    'email'=>'bimala12@gmail.com',
    'password'=>Hash::make('bimala@12'),
    'role'=>'teacher',
    'class'=>'12',
    'stream'=>'technical',
    'subject'=>'Social Studies',
],

[
    'name'=>'Yogendra Acharya',
    'email'=>'yogendra12math@gmail.com',
    'password'=>Hash::make('yogendra@12math'),
    'role'=>'teacher',
    'class'=>'12',
    'stream'=>'technical',
    'subject'=>'Mathematics',
],

[
    'name'=>'Deepak Bhattarai',
    'email'=>'deepak12@gmail.com',
    'password'=>Hash::make('deepak@12'),
    'role'=>'teacher',
    'class'=>'12',
    'stream'=>'technical',
    'subject'=>'Chemistry',
],

[
    'name'=>'Yogendra Acharya',
    'email'=>'yogendra12phy@gmail.com',
    'password'=>Hash::make('yogendra@12phy'),
    'role'=>'teacher',
    'class'=>'12',
    'stream'=>'technical',
    'subject'=>'Physics',
],
        ];

        foreach ($teachers as $teacher) {

            User::updateOrCreate(
                ['email' => $teacher['email']],
                $teacher
            );

        }
    }
}
