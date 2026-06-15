<?php

declare(strict_types=1);

namespace Modules\Enrollments\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\Courses\Models\Course;
use Modules\Enrollments\Exceptions\AlreadyEnrolledException;
use Modules\Enrollments\Services\EnrollUserService;

class EnrollmentController extends Controller
{
    public function store(Request $request, Course $course, EnrollUserService $service): RedirectResponse
    {
        try {
            $service->enroll($request->user(), $course);
            $message = 'تم اشتراكك في الكورس بنجاح!';
        } catch (AlreadyEnrolledException) {
            $message = 'أنت مشترك بالفعل في هذا الكورس.';
        }

        return redirect()
            ->route('lessons.index', $course)
            ->with('status', $message);
    }
}
