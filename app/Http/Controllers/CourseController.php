<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with('instructor')->withCount('modules')->orderBy('created_at', 'desc')->get();
        return view('courses.index', compact('courses'));
    }

    public function show(Course $course)
    {
        $course->load(['instructor', 'modules.lessons']);
        $enrolled = auth()->check() ? auth()->user()->enrollments()->where('course_id', $course->id)->exists() : false;
        return view('courses.show', compact('course', 'enrolled'));
    }
}
