<?php

declare(strict_types=1);

namespace Modules\Courses\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Modules\Courses\Models\Course;

class CourseController extends Controller
{
    public function index(): View
    {
        $courses = Course::orderBy('title')->get();

        return view('courses::index', ['courses' => $courses]);
    }

    public function show(Course $course): View
    {
        return view('courses::show', ['course' => $course]);
    }
}
