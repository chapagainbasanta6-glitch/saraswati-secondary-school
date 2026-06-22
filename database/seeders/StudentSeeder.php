<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class StudentSeeder extends Seeder
{
    public function run()
    {
        $students = [];
        $now = now();
        $defaultPassword = Hash::make('student@123');

        // ================= CLASS 9 (TECHNICAL) =================
        $class9 = [
            'Aasadnya Karsol','Achyut Parajuli','Agrosh Dahal','Alina Ala Magar','Anrit Karki',
            'Anubhav Bhattarai','Anushra Nepal','Apekshya Dongi','Basanta Ghimire','Bidhou Dimal Bairagi',
            'Dawa Tamang','Diwos Ojha','Diwashish Dhungel','Gumsen Solung','Himal Shrestha',
            'Ishika Kunwar','Jenish Ghimire','Kabij Karki','Krishant Adhikari','Namrata Oisha',
            'Prabesh Dhaval','Prabesh Kafle','Pramoda Khatri','Prativa Poudyal','Pritam Babu Niroula',
            'Priyanchan Rai','Priyanka Pokrel','Ruksuya Mukhiya','Rojan Sundas','Sahisha Adhikari',
            'Safal Khalo','Samir Kafle','Sayana Khati','Shisir Dulal','Simral Budhathoki',
            'Siwani Regmi','Sohan Khanal','Suraj Koirala','Suraj Ojha','Susil Dahal',
            'Tulasa Adhikari','Utsab Rijal','Yudin Ghimire','Yunush Pathan','Basanta Dulal'
        ];

        foreach ($class9 as $i => $name) {
            // Remove spaces and special characters from email generation
            $cleanEmailName = preg_replace('/[^a-zA-Z0-9]/', '', strtolower($name));
            $students[] = [
                'name' => $name,
                'email' => $cleanEmailName . '@9.com',
                'password' => $defaultPassword,
                'plain_password' => 'student@123',
                'role' => 'student',
                'class' => 'Class 9 (Technical)', // Updated to map to Prakash Pokharel's Dashboard
                'roll_no' => $i + 1,
                'stream' => 'technical',
                'subject' => null,
                'email_verified_at' => null,
                'remember_token' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        // ================= CLASS 10 (TECHNICAL) =================
        $class10 = [
            'Aasha Pokhrel','Aayusha Bhungana','Abhisekh Lasot','Aditi Thapa','Admond Dhungel',
            'Agram Rijal','Anil Thakur','Anish Chambagam','Ansal Tamang','Anjila Basnet',
            'Aspit Dhimal','Bhuvan Gautam','Darpan Shrestha','Denny Tamang','Desire Nepal',
            'Dibyaw Dahal','Dipal Niroula','Dipson Pokhrel','Diwas Khatiwada','Gauraw Pokhrel',
            'Geema Katwal','Gopal Dhakal','Jesika Limbu','Krisma Adhikari','Manisha Upreti',
            'Manjil Parajuli','Nelang Tamang','Nishant Bohora','Piyong Rai','Prajana Adhikari',
            'Pramila Basnet','Poma Bista','Prince Poudel','Poonsha Katwal','Prathar Subedi',
            'Roshni Limbu','Sadikshya Khadka','Sahadev Chapagain','Samir Shrestha','Samriddhi Bhattarai',
            'Samyog Magar','Sanjana Chaudhary','Saroj Bhattarai','Sonu Chouhan','Sujan Nepal',
            'Sulav Shrestha','Sushil Kharel','Umanga Pokhrel'
        ];

        foreach ($class10 as $i => $name) {
            $cleanEmailName = preg_replace('/[^a-zA-Z0-9]/', '', strtolower($name));
            $students[] = [
                'name' => $name,
                'email' => $cleanEmailName . '@10.com',
                'password' => $defaultPassword,
                'plain_password' => 'student@123',
                'role' => 'student',
                'class' => 'Class 10 (Technical)', // Updated to map to Sanjay Chettri's Dashboard
                'roll_no' => $i + 1,
                'stream' => 'technical',
                'subject' => null,
                'email_verified_at' => null,
                'remember_token' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        // ================= CLASS 11 (TECHNICAL) =================
        $class11 = [
            'Arusha Rai','Anjan Basnet','Apsana Shrestha','Arpit Thapa','Asham Khatiwada',
            'Ashish Murmu Satar','Ashmita Acharya','Basanta Chapagain','Bhojraj Chapagain','Binita Khatiwada',
            'Bipin Kumar Das Tatma','Dikshya Tiwari','Isha Luintel','Januka Thapa','Khagendra Raj Karki',
            'Kripaa Nepali Darnal','Kristina Katuwal','Mingma Sherpa','Nischal Adhikari','Nisha Kumari Rajbanshi',
            'Nishub Bhattarai','Nisparsha Neupane','Parash Nepal','Paridhi Kunwar','Prabin Bhattarai',
            'Pragyan Bhetwal','Prajal Ghorsane','Prapti Karki','Prekshya Khatiwada','Presis Dangal',
            'Priyanka Basnet','Priyansu Karki','Sabanil Upreti','Sagun Shrestha','Saksham Kafle',
            'Sakshi Sharma','Samip Pariyar','Sandip Dahal','Sanskriti Kafle','Shishir Pokhrel',
            'Shreestika Dangal','Siddhartha Gautam','Sital Ghimire','Suraj Chaudhary','Swikriti Dahal',
            'Usap Gurung','Vesh Raj Katuwal','Yugin Dahal'
        ];

        foreach ($class11 as $i => $name) {
            $cleanEmailName = preg_replace('/[^a-zA-Z0-9]/', '', strtolower($name));
            $students[] = [
                'name' => $name,
                'email' => $cleanEmailName . '@11.com',
                'password' => $defaultPassword,
                'plain_password' => 'student@123',
                'role' => 'student',
                'class' => 'Class 11 (Technical)', // Updated to map to Dipak Bhattrai's Dashboard
                'roll_no' => $i + 1,
                'stream' => 'technical',
                'subject' => null,
                'email_verified_at' => null,
                'remember_token' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        // ================= CLASS 12 (TECHNICAL) =================
        $class12 = [
            'Aagaman Raj Sigdel','Anmol Ghimire','Anni Kadel','Anshu Acharya','Anupam Dahal',
            'Apson Khanal','Begam Thapa','Bhabesh Parajuli','Bibisha Bastola','Dinamra Dahal',
            'Dinish Subedi','Dikshant Ghorasaini','Dinesh Tajpuriya','Ehssa Thapa','Isha Niroula',
            'Ishwar Niroula','Jenish Acharya','Jenisha Majhi','Krisima Pandey','Krishna Koirala',
            'Liza Mahat','Manjul Neupane','Nikisha Luitel','Nirvik Regmi','Nisum Lawati',
            'Nivang Timsina','Ram Prasad Dangal','Rista Adhikari','Ritika Dhungel','Rohan Dhimal',
            'Romi Bhandari','Sagar Dhungana','Samrat Bohora','Sayad Limbu','Siddhartha Dahal',
            'Soraj Acharya','Suprim Pandey'
        ];

        foreach ($class12 as $i => $name) {
            $cleanEmailName = preg_replace('/[^a-zA-Z0-9]/', '', strtolower($name));
            $students[] = [
                'name' => $name,
                'email' => $cleanEmailName . '@12.com',
                'password' => $defaultPassword,
                'plain_password' => 'student@123',
                'role' => 'student',
                'class' => 'Class 12 (Technical)', // Updated to map to Tika Dahal's Dashboard
                'roll_no' => $i + 1,
                'stream' => 'technical',
                'subject' => null,
                'email_verified_at' => null,
                'remember_token' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        // Chunk insert data using raw DB mapping to maximize execution speed cleanly
        foreach (array_chunk($students, 40) as $chunk) {
            DB::table('users')->insert($chunk);
        }
    }
}
