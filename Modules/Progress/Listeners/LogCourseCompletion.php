<?php

declare(strict_types=1);

namespace Modules\Progress\Listeners;

use Illuminate\Support\Facades\Log;
use Modules\Progress\Events\CourseCompleted;

class LogCourseCompletion
{
    public function handle(CourseCompleted $event): void
    {
        Log::info('تهانينا — مستخدم أنهى كورس', [
            'user_id'   => $event->user->id,
            'course_id' => $event->course->id,
        ]);
    }
}
