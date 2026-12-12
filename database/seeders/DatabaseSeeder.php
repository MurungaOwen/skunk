<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Progress;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Site Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        $student = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test Learner',
                'password' => Hash::make('password'),
                'role' => 'student',
                'email_verified_at' => now(),
            ]
        );

        $instructors = collect([
            ['name' => 'Alex Instructor', 'email' => 'alex@demo.com'],
            ['name' => 'Jamie Mentor', 'email' => 'jamie@demo.com'],
        ])->map(function ($data) {
            return User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'role' => 'instructor',
                    'email_verified_at' => now(),
                ]
            );
        });

        $coursesData = [
            [
                'title' => 'Laravel Web Development Fundamentals',
                'description' => 'Build modern web applications with Laravel, Blade, and Eloquent. Hands-on projects to ship your first app.',
                'category' => 'Web Development',
                'level' => 'Beginner',
                'image_url' => 'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?auto=format&fit=crop&w=1200&q=80',
                'instructor' => $instructors[0],
                'modules' => [
                    [
                        'title' => 'Getting Started',
                        'lessons' => [
                            ['title' => 'Course Overview & Setup', 'content' => 'Welcome! We will set up PHP, Composer, and Laravel globally, and tour the folder structure.', 'video_url' => 'https://www.youtube.com/embed/ImtZ5yENzgE'],
                            ['title' => 'Routing Basics', 'content' => 'Learn how routes map URLs to controllers, closures, and resource routes.', 'video_url' => 'https://www.youtube.com/embed/MYyJ4PuL4pY'],
                        ],
                    ],
                    [
                        'title' => 'Blade & Layouts',
                        'lessons' => [
                            ['title' => 'Blade Components & Layouts', 'content' => 'Create reusable UI components, layout slots, and navigation patterns.', 'video_url' => 'https://www.youtube.com/embed/4G-mOBR5f7E'],
                            ['title' => 'Tailwind Styling with Breeze', 'content' => 'Wire Tailwind and Breeze, add cards, buttons, and responsive grids.', 'video_url' => 'https://www.youtube.com/embed/mr15Xzb1Ook'],
                        ],
                    ],
                    [
                        'title' => 'Data & Eloquent',
                        'lessons' => [
                            ['title' => 'Eloquent Relationships', 'content' => 'Model relationships with hasMany, belongsTo, eager loading, and scopes.', 'video_url' => 'https://www.youtube.com/embed/xN7Ww0n1s9Q'],
                            ['title' => 'Migrations & Seeding', 'content' => 'Design tables, run migrations, seed sample data, and keep integrity.', 'video_url' => 'https://www.youtube.com/embed/CP1K8pi7Upo'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Product Management Essentials',
                'description' => 'Learn discovery, prioritization, roadmapping, and delivery to ship software customers love.',
                'category' => 'Business',
                'level' => 'Intermediate',
                'image_url' => 'https://images.unsplash.com/photo-1483478550801-ceba5fe50e8e?auto=format&fit=crop&w=1200&q=80',
                'instructor' => $instructors[1],
                'modules' => [
                    [
                        'title' => 'Discovery & Research',
                        'lessons' => [
                            ['title' => 'User Research Foundations', 'content' => 'Interview planning, surveys, and synthesizing insights.', 'video_url' => 'https://www.youtube.com/embed/yUOC-Y0f5ZQ'],
                            ['title' => 'Problem Framing', 'content' => 'Define clear problem statements, personas, and success metrics.', 'video_url' => 'https://www.youtube.com/embed/f84LymEs67Y'],
                        ],
                    ],
                    [
                        'title' => 'Delivery & Launch',
                        'lessons' => [
                            ['title' => 'MVP Scoping', 'content' => 'Prioritize features for maximum learning with minimal effort.', 'video_url' => 'https://www.youtube.com/embed/k32voqQhODc'],
                            ['title' => 'Launch & Iteration', 'content' => 'Ship, measure outcomes, and iterate with feedback loops and experiments.', 'video_url' => 'https://www.youtube.com/embed/mxSbkDzR7MM'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Data Science with Python Crash Course',
                'description' => 'Hands-on intro to Python, pandas, visualization, and modeling with scikit-learn.',
                'category' => 'Data & AI',
                'level' => 'Beginner',
                'image_url' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=1200&q=80',
                'instructor' => $instructors[1],
                'modules' => [
                    [
                        'title' => 'Python Foundations',
                        'lessons' => [
                            ['title' => 'Environment Setup', 'content' => 'Install Python, manage virtualenvs, and use notebooks effectively.', 'video_url' => 'https://www.youtube.com/embed/_uQrJ0TkZlc'],
                            ['title' => 'Working with Data Structures', 'content' => 'Lists, dicts, loops, and comprehensions for data wrangling.', 'video_url' => 'https://www.youtube.com/embed/rfscVS0vtbw'],
                        ],
                    ],
                    [
                        'title' => 'Exploratory Analysis',
                        'lessons' => [
                            ['title' => 'pandas & Cleaning', 'content' => 'Load CSVs, handle missing values, filter, and transform data.', 'video_url' => 'https://www.youtube.com/embed/vmEHCJofslg'],
                            ['title' => 'Visualization Basics', 'content' => 'Plot with matplotlib/seaborn to spot trends and outliers.', 'video_url' => 'https://www.youtube.com/embed/HkUQZ8A0kKU'],
                        ],
                    ],
                    [
                        'title' => 'Modeling Basics',
                        'lessons' => [
                            ['title' => 'Intro to ML & Scikit-Learn', 'content' => 'Train/test split, fit models, evaluate with metrics.', 'video_url' => 'https://www.youtube.com/embed/7eh4d6sabA0'],
                            ['title' => 'Deploying a Simple Model', 'content' => 'Pickle models, basics of serving, and monitoring predictions.', 'video_url' => 'https://www.youtube.com/embed/oV74Najm6Nc'],
                        ],
                    ],
                ],
            ],
        ];

        $createdCourses = [];

        foreach ($coursesData as $courseData) {
            $course = Course::updateOrCreate(
                ['slug' => Str::slug($courseData['title'])],
                [
                    'title' => $courseData['title'],
                    'description' => $courseData['description'],
                    'category' => $courseData['category'],
                    'level' => $courseData['level'],
                    'instructor_id' => $courseData['instructor']->id,
                    'image_url' => $courseData['image_url'] ?? null,
                ]
            );

            foreach ($courseData['modules'] as $moduleIndex => $moduleData) {
                $module = Module::updateOrCreate(
                    ['course_id' => $course->id, 'order' => $moduleIndex + 1],
                    ['title' => $moduleData['title']]
                );

                foreach ($moduleData['lessons'] as $lessonIndex => $lessonData) {
                    Lesson::updateOrCreate(
                        ['module_id' => $module->id, 'order' => $lessonIndex + 1],
                        [
                            'title' => $lessonData['title'],
                            'content' => $lessonData['content'],
                            'video_url' => $lessonData['video_url'] ?? null,
                        ]
                    );
                }
            }

            $createdCourses[] = $course;
        }

        // Enroll the student in the first course and mark initial progress
        if (!empty($createdCourses)) {
            $primaryCourse = $createdCourses[0];
            $primaryCourse->load('modules.lessons');

            $enrollment = Enrollment::updateOrCreate(
                ['user_id' => $student->id, 'course_id' => $primaryCourse->id],
                ['status' => 'active', 'enrolled_at' => now()]
            );

            $firstLessons = $primaryCourse
                ->modules
                ->flatMap->lessons
                ->take(2);

            foreach ($firstLessons as $lesson) {
                Progress::updateOrCreate(
                    ['enrollment_id' => $enrollment->id, 'lesson_id' => $lesson->id],
                    ['completed' => true, 'completed_at' => now()->subDays(2 - $lesson->order)]
                );
            }
        }
    }
}
