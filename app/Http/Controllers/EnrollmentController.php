<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;

class EnrollmentController extends Controller
{
    public function store(Course $course): RedirectResponse
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login');
        }

        $existing = Enrollment::where('user_id', $user->id)->where('course_id', $course->id)->first();
        if ($existing) {
            return redirect()->route('courses.show', $course)->with('status', 'You are already enrolled.');
        }

        Enrollment::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'status' => 'active',
            'enrolled_at' => Carbon::now(),
        ]);

        return redirect()->route('courses.show', $course)->with('status', 'Enrollment successful!');
    }
}
