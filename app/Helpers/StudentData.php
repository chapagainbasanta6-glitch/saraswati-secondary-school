<?php

namespace App\Helpers;

class StudentData
{
    /**
     * All students organized by stream > class > students
     * General stream: Nursery, KG, 1–12
     * Technical stream: 9–12
     */
    public static function all(): array
    {
        return [
            'general' => [
                'Nursery' => [],
                'KG'      => [],
                '1'  => [], '2'  => [], '3'  => [], '4'  => [],
                '5'  => [], '6'  => [], '7'  => [], '8'  => [],
                '9'  => self::class9General(),
                '10' => self::class10General(),
                '11' => self::class11General(),
                '12' => self::class12General(),
            ],
            'technical' => [
                '9'  => self::class9General(),   // same cohort, different stream
                '10' => self::class10General(),
                '11' => self::class11General(),
                '12' => self::class12General(),
            ],
        ];
    }

    public static function class9General(): array
    {
        return [
          'Aasadnya Karsol','Achyut Parajuli','Agrosh Dahal','Alina Ala Magar',
            'Anrit Karki','Anubhav Bhattarai','Anushra Nepal','Apekshya Dongi',
            'Basanta Ghimire','Bidhou Dimal Bairagi','Dawa Tamang','Diwos Ojha',
            'Diwashish Dhungel','Gumsen Solung','Himal Shrestha','Ishika Kunwar',
            'Jenish Ghimire','Kabij Karki','Krishant Adhikari','Namrata Oisha',
            'Prabesh Dhaval','Prabesh Kafle','Pramoda Khatri','Prativa Poudyal',
            'Pritam Babu Niroula','Priyanchan Rai','Priyanka Pokrel','Ruksuya Mukhiya',
            'Rojan Sundas','Sahisha Adhikari','Safal Khalo','Samir Kafle',
            'Sayana Khati','Shisir Dulal','Simral Budhathoki','Siwani Regmi',
            'Sohan Khanal','Suraj Koirala','Suraj Ojha','Susil Dahal',
            'Tulasa Adhikari','Utsab Rijal','Yudin Ghimire','Yunush Pathan',
            'Basanta Dulal',
        ];
    }

    public static function class10General(): array
    {
        return [
           'Aasha Pokhrel','Aayusha Bhungana','Abhisekh Lasot','Aditi Thapa',
            'Admond Dhungel','Agram Rijal','Anil Thakur','Anish Chambagam',
            'Ansal Tamang','Anjila Basnet','Aspit Dhimal','Bhuvan Gautam',
            'Darpan Shrestha','Denny Tamang','Desire Nepal','Dibyaw Dahal',
            'Dipal Niroula','Dipson Pokhrel','Diwas Khatiwada','Gauraw Pokhrel',
            'Geema Katwal','Gopal Dhakal','Jesika Limbu','Krisma Adhikari',
            'Manisha Upreti','Manjil Parajuli','Nelang Tamang','Nishant Bohora',
            'Piyong Rai','Prajana Adhikari','Pramila Basnet','Poma Bista',
            'Prince Poudel','Poonsha Katwal','Prathar Subedi','Roshni Limbu',
            'Sadikshya Khadka','Sahadev Chapagain','Samir Shrestha','Samriddhi Bhattarai',
            'Samyog Magar','Sanjana Chaudhary','Saroj Bhattarai','Sonu Chouhan',
            'Sujan Nepal','Sulav Shrestha','Sushil Kharel','Umanga Pokhrel',
        ];
    }

    public static function class11General(): array
    {
        return [
            'Arusha Rai','Anjan Basnet','Apsana Shrestha','Arpit Thapa',
            'Asham Khatiwada','Ashish Murmu Satar','Ashmita Acharya','Basanta Chapagain',
            'Bhojraj Chapagain','Binita Khatiwada','Bipin Kumar Das Tatma','Dikshya Tiwari',
            'Isha Luintel','Januka Thapa','Khagendra Raj Karki','Kripaa Nepali Darnal',
            'Kristina Katuwal','Mingma Sherpa','Nischal Adhikari','Nisha Kumari Rajbanshi',
            'Nishub Bhattarai','Nisparsha Neupane','Parash Nepal','Paridhi Kunwar',
            'Prabin Bhattarai','Pragyan Bhetwal','Prajal Ghorsane','Prapti Karki',
            'Prekshya Khatiwada','Presis Dangal','Priyanka Basnet','Priyanshu Karki',
            'Sabanil Upreti','Sagun Shrestha','Saksham Kafle','Sakshi Sharma',
            'Samip Pariyar','Sandip Dahal','Sanskriti Kafle','Shishir Pokhrel',
            'Shreestika Dangal','Siddhartha Gautam','Sital Ghimire','Suraj Chaudhary',
            'Swikriti Dahal','Usap Gurung','Vesh Raj Katuwal','Yugin Dahal',
        ];
    }

    public static function class12General(): array
    {
        return [
        'Aagaman Raj Sigdel','Anmol Ghimire','Anni Kadel','Anshu Acharya',
            'Anupam Dahal','Apson Khanal','Begam Thapa','Bhabesh Parajuli',
            'Bibisha Bastola','Dinamra Dahal','Dinish Subedi','Dikshant Ghorasaini',
            'Dinesh Tajpuriya','Ehssa Thapa','Isha Niroula','Ishwar Niroula',
            'Jenish Acharya','Jenisha Majhi','Krisima Pandey','Krishna Koirala',
            'Liza Mahat','Manjul Neupane','Nikisha Luitel','Nirvik Regmi',
            'Nisum Lawati','Nivang Timsina','Ram Prasad Dangal','Rista Adhikari',
            'Ritika Dhungel','Rohan Dhimal','Romi Bhandari','Sagar Dhungana',
            'Samrat Bohora','Sayad Limbu','Siddhartha Dahal','Soraj Acharya',
            'Suprim Pandey',
        ];
    }

    /**
     * Subjects per class / stream
     */
    public static function subjects(string $stream, string|int $class): array
    {
        $class = (string) $class;

        if ($stream === 'technical') {
            return match($class) {
                '9','10' => [
                    'Compulsory Nepali','Compulsory English','Mathematics',
                    'Science & Technology','Social Studies',
                    'Computer Science','Electricity','Workshop Technology',
                    'Health & Physical Education','Optional Math',
                ],
                '11','12' => [
                    'Nepali','English','Mathematics',
                    'Physics','Chemistry',
                    'Computer Science','Civil Engineering Drawing',
                    'Workshop Technology','Health & Physical Education','Optional Math',
                ],
                default => self::generalSubjects($class),
            };
        }

        return self::generalSubjects($class);
    }

    private static function generalSubjects(string $class): array
    {
        return match(true) {
            in_array($class, ['Nursery','KG']) => [
                'English','Nepali','Mathematics','EVS','Drawing','Moral Science',
            ],
            in_array($class, ['1','2','3']) => [
                'English','Nepali','Mathematics','EVS','Social Studies','Drawing',
            ],
            in_array($class, ['4','5','6','7','8']) => [
                'Compulsory English','Compulsory Nepali','Mathematics',
                'Science','Social Studies','Computer','Health & Physical Education',
            ],
            in_array($class, ['9','10']) => [
                'Compulsory Nepali','Compulsory English','Mathematics',
                'Science & Technology','Social Studies',
                'Optional Math','Computer Science',
                'Account / Economics','Health & Physical Education','Moral Education',
            ],
            in_array($class, ['11','12']) => [
                'Nepali','English','Mathematics',
                'Physics','Chemistry','Biology',
                'Computer Science','Account / Economics',
                'Health & Physical Education','Optional Math',
            ],
            default => ['English','Nepali','Mathematics','Science','Social Studies'],
        };
    }
}
