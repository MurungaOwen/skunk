<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LessonController extends Controller
{
    public function show(Request $request, Course $course, Lesson $lesson): View
    {
        $user = $request->user();
        if (!$user) {
            return redirect()->route('login');
        }

        $enrollment = Enrollment::where('course_id', $course->id)
            ->where('user_id', $user->id)
            ->first();

        if (!$enrollment || $lesson->module->course_id !== $course->id) {
            abort(403, 'You are not enrolled in this course.');
        }

        $lesson->load('module.course');
        $enrollment->load('progress');

        $progress = $enrollment->progress()->where('lesson_id', $lesson->id)->first();
        $isCompleted = $progress?->completed ?? false;

        return view('lessons.show', [
            'course' => $course,
            'lesson' => $lesson,
            'enrollment' => $enrollment,
            'isCompleted' => $isCompleted,
            'progress' => $progress,
        ]);
    }
}
