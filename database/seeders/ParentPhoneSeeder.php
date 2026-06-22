<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;

class ParentPhoneSeeder extends Seeder
{
    public function run(): void
    {
        // ─────────────────────────────────────────────────────────
        // HOW TO USE:
        //
        // 1. Replace 98XXXXXXXX with the real parent phone number.
        //    Format: 10-digit Nepali number (e.g. 9812345678)
        //
        // 2. Run:  php artisan db:seed --class=ParentPhoneSeeder
        //
        // Safe to run multiple times — uses update(), not insert().
        // No apikey needed — Fonnte sends from school's own number.
        // ─────────────────────────────────────────────────────────

        $data = [

            // ══════════════════════════════════════════════════════
            // TECHNICAL CLASS 9
            // ══════════════════════════════════════════════════════
            'Aasadnya Karsol'       => '98XXXXXXXX',
            'Achyut Parajuli'       => '98XXXXXXXX',
            'Agrosh Dahal'          => '98XXXXXXXX',
            'Alina Ala Magar'       => '98XXXXXXXX',
            'Anrit Karki'           => '98XXXXXXXX',
            'Anubhav Bhattarai'     => '98XXXXXXXX',
            'Anushra Nepal'         => '98XXXXXXXX',
            'Apekshya Dongi'        => '98XXXXXXXX',
            'Basanta Ghimire'       => '98XXXXXXXX',
            'Bidhou Dimal Bairagi'  => '98XXXXXXXX',
            'Dawa Tamang'           => '98XXXXXXXX',
            'Diwos Ojha'            => '98XXXXXXXX',
            'Diwashish Dhungel'     => '98XXXXXXXX',
            'Gumsen Solung'         => '98XXXXXXXX',
            'Himal Shrestha'        => '98XXXXXXXX',
            'Ishika Kunwar'         => '98XXXXXXXX',
            'Jenish Ghimire'        => '98XXXXXXXX',
            'Kabij Karki'           => '98XXXXXXXX',
            'Krishant Adhikari'     => '98XXXXXXXX',
            'Namrata Oisha'         => '98XXXXXXXX',
            'Prabesh Dhaval'        => '98XXXXXXXX',
            'Prabesh Kafle'         => '98XXXXXXXX',
            'Pramoda Khatri'        => '98XXXXXXXX',
            'Prativa Poudyal'       => '98XXXXXXXX',
            'Pritam Babu Niroula'   => '98XXXXXXXX',
            'Priyanchan Rai'        => '98XXXXXXXX',
            'Priyanka Pokrel'       => '98XXXXXXXX',
            'Ruksuya Mukhiya'       => '98XXXXXXXX',
            'Rojan Sundas'          => '98XXXXXXXX',
            'Sahisha Adhikari'      => '98XXXXXXXX',
            'Safal Khalo'           => '98XXXXXXXX',
            'Samir Kafle'           => '98XXXXXXXX',
            'Sayana Khati'          => '98XXXXXXXX',
            'Shisir Dulal'          => '98XXXXXXXX',
            'Simral Budhathoki'     => '98XXXXXXXX',
            'Siwani Regmi'          => '98XXXXXXXX',
            'Sohan Khanal'          => '98XXXXXXXX',
            'Suraj Koirala'         => '98XXXXXXXX',
            'Suraj Ojha'            => '98XXXXXXXX',
            'Susil Dahal'           => '98XXXXXXXX',
            'Tulasa Adhikari'       => '98XXXXXXXX',
            'Utsab Rijal'           => '98XXXXXXXX',
            'Yudin Ghimire'         => '98XXXXXXXX',
            'Yunush Pathan'         => '98XXXXXXXX',
            'Basanta Dulal'         => '98XXXXXXXX',

            // ══════════════════════════════════════════════════════
            // TECHNICAL CLASS 10
            // ══════════════════════════════════════════════════════
            'Aasha Pokhrel'         => '98XXXXXXXX',
            'Aayusha Bhungana'      => '98XXXXXXXX',
            'Abhisekh Lasot'        => '98XXXXXXXX',
            'Aditi Thapa'           => '98XXXXXXXX',
            'Admond Dhungel'        => '98XXXXXXXX',
            'Agram Rijal'           => '98XXXXXXXX',
            'Anil Thakur'           => '98XXXXXXXX',
            'Anish Chambagam'       => '98XXXXXXXX',
            'Ansal Tamang'          => '98XXXXXXXX',
            'Anjila Basnet'         => '98XXXXXXXX',
            'Aspit Dhimal'          => '98XXXXXXXX',
            'Bhuvan Gautam'         => '98XXXXXXXX',
            'Darpan Shrestha'       => '98XXXXXXXX',
            'Denny Tamang'          => '98XXXXXXXX',
            'Desire Nepal'          => '98XXXXXXXX',
            'Dibyaw Dahal'          => '98XXXXXXXX',
            'Dipal Niroula'         => '98XXXXXXXX',
            'Dipson Pokhrel'        => '98XXXXXXXX',
            'Diwas Khatiwada'       => '98XXXXXXXX',
            'Gauraw Pokhrel'        => '98XXXXXXXX',
            'Geema Katwal'          => '98XXXXXXXX',
            'Gopal Dhakal'          => '98XXXXXXXX',
            'Jesika Limbu'          => '98XXXXXXXX',
            'Krisma Adhikari'       => '98XXXXXXXX',
            'Manisha Upreti'        => '98XXXXXXXX',
            'Manjil Parajuli'       => '98XXXXXXXX',
            'Nelang Tamang'         => '98XXXXXXXX',
            'Nishant Bohora'        => '98XXXXXXXX',
            'Piyong Rai'            => '98XXXXXXXX',
            'Prajana Adhikari'      => '98XXXXXXXX',
            'Pramila Basnet'        => '98XXXXXXXX',
            'Poma Bista'            => '98XXXXXXXX',
            'Prince Poudel'         => '98XXXXXXXX',
            'Poonsha Katwal'        => '98XXXXXXXX',
            'Prathar Subedi'        => '98XXXXXXXX',
            'Roshni Limbu'          => '98XXXXXXXX',
            'Sadikshya Khadka'      => '98XXXXXXXX',
            'Sahadev Chapagain'     => '98XXXXXXXX',
            'Samir Shrestha'        => '98XXXXXXXX',
            'Samriddhi Bhattarai'   => '98XXXXXXXX',
            'Samyog Magar'          => '98XXXXXXXX',
            'Sanjana Chaudhary'     => '98XXXXXXXX',
            'Saroj Bhattarai'       => '98XXXXXXXX',
            'Sonu Chouhan'          => '98XXXXXXXX',
            'Sujan Nepal'           => '98XXXXXXXX',
            'Sulav Shrestha'        => '98XXXXXXXX',
            'Sushil Kharel'         => '98XXXXXXXX',
            'Umanga Pokhrel'        => '98XXXXXXXX',

            // ══════════════════════════════════════════════════════
            // TECHNICAL CLASS 11
            // ══════════════════════════════════════════════════════
            'Arusha Rai'            => '98XXXXXXXX',
            'Anjan Basnet'          => '98XXXXXXXX',
            'Apsana Shrestha'       => '98XXXXXXXX',
            'Arpit Thapa'           => '98XXXXXXXX',
            'Asham Khatiwada'       => '98XXXXXXXX',
            'Ashish Murmu Satar'    => '98XXXXXXXX',
            'Ashmita Acharya'       => '98XXXXXXXX',
            'Basanta Chapagain'     => '9807997655',
            'Bhojraj Chapagain'     => '9842771437',
            'Binita Khatiwada'      => '98XXXXXXXX',
            'Bipin Kumar Das Tatma' => '98XXXXXXXX',
            'Dikshya Tiwari'        => '98XXXXXXXX',
            'Isha Luintel'          => '98XXXXXXXX',
            'Januka Thapa'          => '98XXXXXXXX',
            'Khagendra Raj Karki'   => '98XXXXXXXX',
            'Kripaa Nepali Darnal'  => '98XXXXXXXX',
            'Kristina Katuwal'      => '98XXXXXXXX',
            'Mingma Sherpa'         => '98XXXXXXXX',
            'Nischal Adhikari'      => '98XXXXXXXX',
            'Nisha Kumari Rajbanshi'=> '98XXXXXXXX',
            'Nishub Bhattarai'      => '9842100471',
            'Nisparsha Neupane'     => '98XXXXXXXX',
            'Parash Nepal'          => '98XXXXXXXX',
            'Paridhi Kunwar'        => '98XXXXXXXX',
            'Prabin Bhattarai'      => '98XXXXXXXX',
            'Pragyan Bhetwal'       => '9713560710',
            'Prajal Ghorsane'       => '98XXXXXXXX',
            'Prapti Karki'          => '98XXXXXXXX',
            'Prekshya Khatiwada'    => '98XXXXXXXX',
            'Presis Dangal'         => '98XXXXXXXX',
            'Priyanka Basnet'       => '98XXXXXXXX',
            'Priyansu Karki'        => '98XXXXXXXX',
            'Sabanil Upreti'        => '98XXXXXXXX',
            'Sagun Shrestha'        => '98XXXXXXXX',
            'Saksham Kafle'         => '98XXXXXXXX',
            'Sakshi Sharma'         => '98XXXXXXXX',
            'Samip Pariyar'         => '98XXXXXXXX',
            'Sandip Dahal'          => '98XXXXXXXX',
            'Sanskriti Kafle'       => '98XXXXXXXX',
            'Shishir Pokhrel'       => '98XXXXXXXX',
            'Shreestika Dangal'     => '98XXXXXXXX',
            'Siddhartha Gautam'     => '98XXXXXXXX',
            'Sital Ghimire'         => '98XXXXXXXX',
            'Suraj Chaudhary'       => '98XXXXXXXX',
            'Swikriti Dahal'        => '98XXXXXXXX',
            'Usap Gurung'           => '98XXXXXXXX',
            'Vesh Raj Katuwal'      => '98XXXXXXXX',
            'Yugin Dahal'           => '98XXXXXXXX',

            // ══════════════════════════════════════════════════════
            // TECHNICAL CLASS 12
            // ══════════════════════════════════════════════════════
            'Aagaman Raj Sigdel'    => '98XXXXXXXX',
            'Anmol Ghimire'         => '98XXXXXXXX',
            'Anni Kadel'            => '98XXXXXXXX',
            'Anshu Acharya'         => '98XXXXXXXX',
            'Anupam Dahal'          => '98XXXXXXXX',
            'Apson Khanal'          => '98XXXXXXXX',
            'Begam Thapa'           => '98XXXXXXXX',
            'Bhabesh Parajuli'      => '98XXXXXXXX',
            'Bibisha Bastola'       => '98XXXXXXXX',
            'Dinamra Dahal'         => '98XXXXXXXX',
            'Dinish Subedi'         => '98XXXXXXXX',
            'Dikshant Ghorasaini'   => '98XXXXXXXX',
            'Dinesh Tajpuriya'      => '98XXXXXXXX',
            'Ehssa Thapa'           => '98XXXXXXXX',
            'Isha Niroula'          => '98XXXXXXXX',
            'Ishwar Niroula'        => '98XXXXXXXX',
            'Jenish Acharya'        => '98XXXXXXXX',
            'Jenisha Majhi'         => '98XXXXXXXX',
            'Krisima Pandey'        => '98XXXXXXXX',
            'Krishna Koirala'       => '98XXXXXXXX',
            'Liza Mahat'            => '98XXXXXXXX',
            'Manjul Neupane'        => '98XXXXXXXX',
            'Nikisha Luitel'        => '98XXXXXXXX',
            'Nirvik Regmi'          => '98XXXXXXXX',
            'Nisum Lawati'          => '98XXXXXXXX',
            'Nivang Timsina'        => '98XXXXXXXX',
            'Ram Prasad Dangal'     => '98XXXXXXXX',
            'Rista Adhikari'        => '98XXXXXXXX',
            'Ritika Dhungel'        => '98XXXXXXXX',
            'Rohan Dhimal'          => '98XXXXXXXX',
            'Romi Bhandari'         => '98XXXXXXXX',
            'Sagar Dhungana'        => '98XXXXXXXX',
            'Samrat Bohora'         => '98XXXXXXXX',
            'Sayad Limbu'           => '98XXXXXXXX',
            'Siddhartha Dahal'      => '98XXXXXXXX',
            'Soraj Acharya'         => '98XXXXXXXX',
            'Suprim Pandey'         => '98XXXXXXXX',

            // ══════════════════════════════════════════════════════
            // GENERAL CLASSES — add names + phones as you collect
            // ══════════════════════════════════════════════════════
            // 'Student Name' => '98XXXXXXXX',
        ];

        $updated  = 0;
        $notFound = [];

        foreach ($data as $name => $phone) {
            $affected = Student::where('name', $name)->update([
                'parent_phone' => $phone,
                'updated_at'   => now(),
            ]);

            if ($affected === 0) {
                $notFound[] = $name;
            } else {
                $updated += $affected;
            }
        }

        $this->command->info("✅ Updated {$updated} students with parent phones.");

        if (!empty($notFound)) {
            $this->command->warn("⚠  These names were NOT found in the students table — check spelling:");
            foreach ($notFound as $n) {
                $this->command->warn("   - {$n}");
            }
        }
    }
}
