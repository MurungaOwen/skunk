<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Progress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;

class ProgressController extends Controller
{
    public function complete(Course $course, Lesson $lesson): RedirectResponse
    {
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login');
        }

        $enrollment = Enrollment::where('course_id', $course->id)
            ->where('user_id', $user->id)
            ->first();

        if (!$enrollment || $lesson->module->course_id !== $course->id) {
            abort(403, 'Unauthorized');
        }

        Progress::updateOrCreate(
            [
                'enrollment_id' => $enrollment->id,
                'lesson_id' => $lesson->id,
            ],
            [
                'completed' => true,
                'completed_at' => Carbon::now(),
            ]
        );

        return back()->with('status', 'Lesson marked as complete!');
    }
}
