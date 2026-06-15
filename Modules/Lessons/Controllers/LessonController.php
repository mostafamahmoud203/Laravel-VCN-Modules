<?php

declare(strict_types=1);

namespace Modules\Lessons\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Modules\Courses\Models\Course;
use Modules\Lessons\Models\Lesson;

class LessonController extends Controller
{
    public function index(Course $course): View
    {
        $lessons = Lesson::where('course_id', $course->id)
            ->orderBy('position')
            ->get();

        return view('lessons::index', [
            'course'  => $course,
            'lessons' => $lessons,
        ]);
    }

    public function show(Course $course, Lesson $lesson): View
    {
        // حماية: اتأكد إن الدرس فعلاً تابع للكورس ده
        abort_unless($lesson->course_id === $course->id, 404);

        return view('lessons::show', [
            'course' => $course,
            'lesson' => $lesson,
        ]);
    }
}
