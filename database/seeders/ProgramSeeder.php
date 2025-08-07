<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $programs = [
            // Online Programs
            [
                'name' => 'Kids English Online',
                'type' => 'online',
                'category' => 'Kids',
                'duration' => 'Flexible',
                'description' => 'Interactive English learning program designed specifically for children aged 4-12.',
                'price' => 500000,
                'commission_rate' => 15.00,
            ],
            [
                'name' => 'Teen English Online',
                'type' => 'online',
                'category' => 'Teen',
                'duration' => 'Flexible',
                'description' => 'Engaging English program for teenagers aged 13-17 with focus on communication skills.',
                'price' => 650000,
                'commission_rate' => 15.00,
            ],
            [
                'name' => 'TOEFL Preparation Online',
                'type' => 'online',
                'category' => 'TOEFL',
                'duration' => '8 weeks',
                'description' => 'Comprehensive TOEFL preparation course with practice tests and expert guidance.',
                'price' => 1200000,
                'commission_rate' => 20.00,
            ],
            [
                'name' => 'Easy Peasy English',
                'type' => 'online',
                'category' => 'Easy Peasy',
                'duration' => 'Self-paced',
                'description' => 'Beginner-friendly English course with simple and fun learning approach.',
                'price' => 350000,
                'commission_rate' => 12.00,
            ],
            [
                'name' => 'Private English Tutoring',
                'type' => 'online',
                'category' => 'Private',
                'duration' => 'Flexible',
                'description' => 'One-on-one personalized English tutoring sessions online.',
                'price' => 800000,
                'commission_rate' => 18.00,
            ],
            [
                'name' => 'General English Online',
                'type' => 'online',
                'category' => 'General English',
                'duration' => '12 weeks',
                'description' => 'Comprehensive general English course covering all four skills.',
                'price' => 750000,
                'commission_rate' => 15.00,
            ],
            [
                'name' => 'Speaking Booster Online',
                'type' => 'online',
                'category' => 'Speaking Booster',
                'duration' => '6 weeks',
                'description' => 'Intensive speaking practice program to boost confidence and fluency.',
                'price' => 600000,
                'commission_rate' => 16.00,
            ],
            [
                'name' => 'Grammar Booster Online',
                'type' => 'online',
                'category' => 'Grammar Booster',
                'duration' => '8 weeks',
                'description' => 'Focused grammar improvement program with practical exercises.',
                'price' => 550000,
                'commission_rate' => 14.00,
            ],

            // Offline Programs (Pare)
            [
                'name' => 'English Camp Pare - 2 Weeks',
                'type' => 'offline',
                'category' => 'Intensive',
                'location' => 'Pare, Kediri',
                'duration' => '2 weeks',
                'description' => 'Intensive English immersion program in the famous English village of Pare.',
                'price' => 2500000,
                'commission_rate' => 25.00,
            ],
            [
                'name' => 'English Camp Pare - 1 Month',
                'type' => 'offline',
                'category' => 'Intensive',
                'location' => 'Pare, Kediri',
                'duration' => '1 month',
                'description' => 'One-month comprehensive English immersion experience in Pare.',
                'price' => 4000000,
                'commission_rate' => 25.00,
            ],
            [
                'name' => 'English Camp Pare - 2 Months',
                'type' => 'offline',
                'category' => 'Intensive',
                'location' => 'Pare, Kediri',
                'duration' => '2 months',
                'description' => 'Extended two-month English intensive program for serious learners.',
                'price' => 7500000,
                'commission_rate' => 30.00,
            ],
            [
                'name' => 'English Camp Pare - 3 Months',
                'type' => 'offline',
                'category' => 'Intensive',
                'location' => 'Pare, Kediri',
                'duration' => '3 months',
                'description' => 'Complete three-month English transformation program.',
                'price' => 10000000,
                'commission_rate' => 30.00,
            ],
            [
                'name' => 'TOEFL Preparation Pare',
                'type' => 'offline',
                'category' => 'TOEFL',
                'location' => 'Pare, Kediri',
                'duration' => '6 weeks',
                'description' => 'Intensive TOEFL preparation in Pare with experienced instructors.',
                'price' => 3500000,
                'commission_rate' => 25.00,
            ],
            [
                'name' => 'RPL English Program',
                'type' => 'offline',
                'category' => 'RPL',
                'location' => 'Pare, Kediri',
                'duration' => '4 weeks',
                'description' => 'Recognition of Prior Learning program for experienced English users.',
                'price' => 2000000,
                'commission_rate' => 20.00,
            ],
            [
                'name' => 'Kapal Pesiar English',
                'type' => 'offline',
                'category' => 'Kapal Pesiar',
                'location' => 'Pare, Kediri',
                'duration' => '8 weeks',
                'description' => 'Specialized English program for cruise ship job preparation.',
                'price' => 5000000,
                'commission_rate' => 28.00,
            ],

            // Group Programs (Rombongan)
            [
                'name' => 'English Trip Group Program',
                'type' => 'group',
                'category' => 'English Trip',
                'duration' => '1 week',
                'description' => 'Educational English trip combining learning with tourism experience.',
                'price' => 1500000,
                'commission_rate' => 20.00,
            ],
            [
                'name' => 'Special English Day',
                'type' => 'group',
                'category' => 'Special English Day',
                'duration' => '1 day',
                'description' => 'Intensive one-day English workshop for groups and organizations.',
                'price' => 300000,
                'commission_rate' => 15.00,
            ],
            [
                'name' => 'Tutor Visit Program',
                'type' => 'group',
                'category' => 'Tutor Visit',
                'duration' => 'Flexible',
                'description' => 'English tutors visit your location for group classes.',
                'price' => 800000,
                'commission_rate' => 18.00,
            ],

            // Branch Programs
            [
                'name' => 'Cilukba (TK/Pre-school) - Malang',
                'type' => 'branch',
                'category' => 'Cilukba',
                'location' => 'Malang',
                'duration' => '1 semester',
                'description' => 'Fun English program for kindergarten and pre-school children in Malang.',
                'price' => 400000,
                'commission_rate' => 12.00,
            ],
            [
                'name' => 'Hompimpa (SD) - Malang',
                'type' => 'branch',
                'category' => 'Hompimpa',
                'location' => 'Malang',
                'duration' => '1 semester',
                'description' => 'Interactive English program for elementary school students in Malang.',
                'price' => 450000,
                'commission_rate' => 12.00,
            ],
            [
                'name' => 'Hip Hip Hurray (SMP) - Sidoarjo',
                'type' => 'branch',
                'category' => 'Hip Hip Hurray',
                'location' => 'Sidoarjo',
                'duration' => '1 semester',
                'description' => 'Engaging English program for junior high school students in Sidoarjo.',
                'price' => 500000,
                'commission_rate' => 14.00,
            ],
            [
                'name' => 'Insight Out (SMA) - Nganjuk',
                'type' => 'branch',
                'category' => 'Insight Out',
                'location' => 'Nganjuk',
                'duration' => '1 semester',
                'description' => 'Advanced English program for senior high school students in Nganjuk.',
                'price' => 550000,
                'commission_rate' => 14.00,
            ],
        ];

        foreach ($programs as $program) {
            Program::firstOrCreate(['name' => $program['name']], $program);
        }
    }
}