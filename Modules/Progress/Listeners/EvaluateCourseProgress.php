<?php

declare(strict_types=1);

namespace Modules\Progress\Listeners;

use Modules\Progress\Events\CourseCompleted;
use Modules\Progress\Events\LessonCompleted;
use Modules\Progress\Services\CourseProgressService;

class EvaluateCourseProgress
{
    public function __construct(private CourseProgressService $progress)
    {
    }

    public function handle(LessonCompleted $event): void
    {
        $course = $event->lesson->course;

        // لو المستخدم خلّص كل دروس الكورس، نطلق حدث «أنهى الكورس»
        if ($this->progress->hasCompletedCourse($event->user, $course)) {
            event(new CourseCompleted($event->user, $course));
        }
    }
}
