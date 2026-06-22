<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {


        // 2. Seed Subject Teachers
        $teachers = [



            // ================= CLASS 9 =================

            ['name'=>'Yubraj Nepal', 'email'=>'yubraj9@gmail.com', 'class'=>'9', 'subject'=>'Mathematics'],

            ['name'=>'Santosh Thakur', 'email'=>'santosh9@gmail.com', 'class'=>'9', 'subject'=>'English'],

            ['name'=>'Shiva Pranav Regmi', 'email'=>'shiva9@gmail.com', 'class'=>'9', 'subject'=>'Nepali'],

            ['name'=>'Deepak Bhattarai', 'email'=>'deepak9@gmail.com', 'class'=>'9', 'subject'=>'Science'],

            ['name'=>'Kulraj Poudel', 'email'=>'kulraj9@gmail.com', 'class'=>'9', 'subject'=>'Optional Mathematics'],

            ['name'=>'Laxman Pandey', 'email'=>'laxman9@gmail.com', 'class'=>'9', 'subject'=>'C Programming'],

            ['name'=>'Aniel Gurung', 'email'=>'aniel9@gmail.com', 'class'=>'9', 'subject'=>'Electro-System'],

            ['name'=>'Sanjay Chettri', 'email'=>'sanjay9@gmail.com', 'class'=>'9', 'subject'=>'Computer Fundamentals'],

            ['name'=>'Prakash Pokhrel', 'email'=>'prakash9@gmail.com', 'class'=>'9', 'subject'=>'Website Design'],



            // ================= CLASS 10 =================

            ['name'=>'Aniel Gurung', 'email'=>'aniel10@gmail.com', 'class'=>'10', 'subject'=>'Mathematics'],

            ['name'=>'Santosh Thakur', 'email'=>'santosh10@gmail.com', 'class'=>'10', 'subject'=>'English'],

            ['name'=>'Shiva Dhakal', 'email'=>'shiva10@gmail.com', 'class'=>'10', 'subject'=>'Nepali'],

            ['name'=>'Manoj Gajurel', 'email'=>'manoj10@gmail.com', 'class'=>'10', 'subject'=>'Optional Math'],

            ['name'=>'Yogendra Acharya', 'email'=>'yogendra10@gmail.com', 'class'=>'10', 'subject'=>'Science'],

            ['name'=>'Laxman Pandey', 'email'=>'laxman10@gmail.com', 'class'=>'10', 'subject'=>'C++'],

            ['name'=>'Prakash Pokhrel', 'email'=>'prakash10@gmail.com', 'class'=>'10', 'subject'=>'DBMS'],

            ['name'=>'Aniel Tech', 'email'=>'anieltech10@gmail.com', 'class'=>'10', 'subject'=>'Electronics'],

            ['name'=>'Sanjay Chettri', 'email'=>'sanjay10@gmail.com', 'class'=>'10', 'subject'=>'Computer Hardware'],



            // ================= CLASS 11 =================

            ['name'=>'Tika Dahal', 'email'=>'tika11java@gmail.com', 'class'=>'11', 'subject'=>'Java Programming'],

            ['name'=>'Tika Dahal', 'email'=>'tika11os@gmail.com', 'class'=>'11', 'subject'=>'Operating System'],

            ['name'=>'Santosh Thakur', 'email'=>'santosh11@gmail.com', 'class'=>'11', 'subject'=>'English'],

            ['name'=>'Shiva Dhakal', 'email'=>'shiva11@gmail.com', 'class'=>'11', 'subject'=>'Nepali'],

            ['name'=>'Deepak Bhattarai', 'email'=>'deepak11@gmail.com', 'class'=>'11', 'subject'=>'Chemistry'],

            ['name'=>'Yogendra Acharya', 'email'=>'yogendra11@gmail.com', 'class'=>'11', 'subject'=>'Physics'],

            ['name'=>'Sumit Shah', 'email'=>'sumit11coa@gmail.com', 'class'=>'11', 'subject'=>'Computer Architecture'],

            ['name'=>'Yubraj Nepal', 'email'=>'yubraj11@gmail.com', 'class'=>'11', 'subject'=>'Mathematics'],

            ['name'=>'Sumit Shah', 'email'=>'sumit11web@gmail.com', 'class'=>'11', 'subject'=>'Web Development'],



            // ================= CLASS 12 =================

            ['name'=>'Tika Dahal', 'email'=>'tika12@gmail.com', 'class'=>'12', 'subject'=>'Visual Programming'],

            ['name'=>'Prakash Pokhrel', 'email'=>'prakash12@gmail.com', 'class'=>'12', 'subject'=>'Computer Network'],

            ['name'=>'Sumit Shah', 'email'=>'sumit12ct@gmail.com', 'class'=>'12', 'subject'=>'Contemporary Tech'],

            ['name'=>'Aniel Gurung', 'email'=>'aniel12@gmail.com', 'class'=>'12', 'subject'=>'Software Engineering'],

            ['name'=>'Santosh Thakur', 'email'=>'santosh12@gmail.com', 'class'=>'12', 'subject'=>'English'],

            ['name'=>'Bimala Mishra', 'email'=>'bimala12@gmail.com', 'class'=>'12', 'subject'=>'Social Studies'],

            ['name'=>'Yogendra Acharya', 'email'=>'yogendra12math@gmail.com', 'class'=>'12', 'subject'=>'Mathematics'],

            ['name'=>'Deepak Bhattarai', 'email'=>'deepak12@gmail.com', 'class'=>'12', 'subject'=>'Chemistry'],




        ];

        foreach ($teachers as $t) {
            $password = strtolower(str_replace(' ', '', $t['name'])) . '@123';

            User::updateOrCreate(
                ['email' => $t['email']],
                [
                    'name' => $t['name'],
                    'password' => Hash::make($password),
                    'role' => 'teacher',
                    'class' => $t['class'],
                    'stream' => 'technical',
                    'subject' => $t['subject'],
                ]
            );
        }
    }
}
