<?php

declare(strict_types=1);

namespace Modules\Progress\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\Courses\Models\Course;
use Modules\Lessons\Models\Lesson;
use Modules\Progress\Services\CompleteLessonService;
use Modules\Progress\Services\CourseProgressService;

class ProgressController extends Controller
{
    public function complete(
        Request $request,
        Course $course,
        Lesson $lesson,
        CompleteLessonService $service
    ): RedirectResponse {
        abort_unless($lesson->course_id === $course->id, 404);

        $service->complete($request->user(), $lesson);

        return back()->with('status', 'تم إنهاء الدرس!');
    }

    public function dashboard(Request $request, CourseProgressService $progress): View
    {
        return view('progress::dashboard', [
            'items' => $progress->summaryFor($request->user()),
        ]);
    }
}
