<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => env('STUDENTHUB_ADMIN_EMAIL', 'admin@studenthub.test')],
            [
                'name' => 'StudentHub Administrator',
                'password' => Hash::make(env('STUDENTHUB_ADMIN_PASSWORD', 'ChangeMe123!')),
                'role' => 'admin',
            ]
        );

        $courses = [
            ['code' => 'BCS', 'name' => 'Bachelor of Computer Science'],
            ['code' => 'BIT', 'name' => 'Bachelor of Information Technology'],
            ['code' => 'BBA', 'name' => 'Bachelor of Business Administration'],
            ['code' => 'BSCM', 'name' => 'Bachelor of Science in Mathematics'],
            ['code' => 'BED', 'name' => 'Bachelor of Education'],
        ];

        foreach ($courses as $course) {
            Course::firstOrCreate(['code' => $course['code']], $course);
        }

        if (Student::count() === 0) {
            $courseIds = Course::query()->pluck('id')->all();
            Student::factory()->count(100)->state(
                fn () => ['course_id' => fake()->randomElement($courseIds)]
            )->create();
        }
    }
}
