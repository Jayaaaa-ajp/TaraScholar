<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Scholarship;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::updateOrCreate(
            ['email' => 'admin@davao-scholarship.local'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Create sample student users
        User::updateOrCreate(
            ['email' => 'juan@example.com'],
            [
                'name' => 'Juan Dela Cruz',
                'password' => Hash::make('password'),
                'role' => 'student',
            ]
        );

        User::updateOrCreate(
            ['email' => 'maria@example.com'],
            [
                'name' => 'Maria Santos',
                'password' => Hash::make('password'),
                'role' => 'student',
            ]
        );

        // Create sample scholarships
        Scholarship::updateOrCreate(
            ['title' => 'Davao Excellence Scholarship'],
            [
                'description' => 'A prestigious scholarship for outstanding students in Davao pursuing higher education. This scholarship aims to support deserving scholars who demonstrate academic excellence and financial need.',
                'amount' => 50000.00,
                'provider' => 'Davao City Government',
                'requirements' => "- High school diploma or equivalent\n- Minimum GPA of 3.0\n- Proof of residency in Davao\n- Financial need assessment\n- Letters of recommendation\n- Essay on academic goals",
                'application_deadline' => now()->addMonths(3),
                'slots' => 10,
                'status' => 'active',
                'url' => 'https://davaocity.gov.ph/scholarships/excellence-scholarship',
            ]
        );

        Scholarship::updateOrCreate(
            ['title' => 'Tech Innovation Scholarship'],
            [
                'description' => 'Supporting students pursuing information technology and computer science programs. This scholarship recognizes the importance of tech talent in driving innovation in Mindanao.',
                'amount' => 40000.00,
                'provider' => 'Mindanao Technology Association',
                'requirements' => "- Enrolled in IT/CS program\n- Minimum GPA of 2.8\n- Portfolio or coding project samples\n- Letter of intent\n- Technical aptitude demonstration",
                'application_deadline' => now()->addMonths(2),
                'slots' => 5,
                'status' => 'active',
                'url' => 'https://mindanaotech.org/scholarships/tech-innovation',
            ]
        );

        Scholarship::updateOrCreate(
            ['title' => 'Healthcare Heroes Scholarship'],
            [
                'description' => 'Dedicated to aspiring healthcare professionals including nurses, doctors, and medical technologists committed to serving underserved communities in Davao and Mindanao.',
                'amount' => 60000.00,
                'provider' => 'Davao Medical Association',
                'requirements' => "- Pre-medical, nursing, or health sciences student\n- Minimum GPA of 3.2\n- Community service experience\n- Statement of commitment to healthcare\n- Medical examination results",
                'application_deadline' => now()->addMonths(4),
                'slots' => 8,
                'status' => 'active',
                'url' => 'https://davaomedical.org/scholarships/healthcare-heroes',
            ]
        );

        Scholarship::updateOrCreate(
            ['title' => 'Environmental Studies Scholarship'],
            [
                'description' => 'For students committed to environmental conservation and sustainable development in the Philippines. Join us in protecting Davao\'s natural resources.',
                'amount' => 35000.00,
                'provider' => 'Davao Environmental Foundation',
                'requirements' => "- Environmental science, forestry, or related field\n- Minimum GPA of 2.9\n- Environmental advocacy experience\n- Research proposal\n- Environmental awareness essay",
                'application_deadline' => now()->addMonths(5),
                'slots' => 6,
                'status' => 'active',
                'url' => 'https://davaoenvironment.org/scholarships/environmental-studies',
            ]
        );

        Scholarship::updateOrCreate(
            ['title' => 'Arts and Culture Scholarship'],
            [
                'description' => 'Nurturing talented individuals in the arts, music, theater, and cultural studies to preserve and promote Davao\'s rich cultural heritage.',
                'amount' => 30000.00,
                'provider' => 'Davao Arts Council',
                'requirements' => "- Fine arts, music, theater, or cultural studies program\n- Portfolio of artistic work\n- Letter of recommendation from mentor\n- Statement of artistic vision\n- Minimum GPA of 2.7",
                'application_deadline' => now()->addMonths(2),
                'slots' => 7,
                'status' => 'active',
                'url' => 'https://davaoarts.org/scholarships/arts-culture',
            ]
        );
    }
}
