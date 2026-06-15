<?php

declare(strict_types=1);

namespace Modules\Enrollments\Middleware;

use Closure;
use Illuminate\Http\Request;
use Modules\Courses\Models\Course;
use Modules\Enrollments\Services\EnrollUserService;
use Symfony\Component\HttpFoundation\Response;

class EnsureEnrolled
{
    public function __construct(private EnrollUserService $enrollments)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $course = $request->route('course');

        abort_unless(
            $course instanceof Course
                && $this->enrollments->isEnrolled($request->user(), $course),
            403,
            'لازم تشترك في الكورس الأول.'
        );

        return $next($request);
    }
}
