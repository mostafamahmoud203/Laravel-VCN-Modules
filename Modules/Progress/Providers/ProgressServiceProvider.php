<?php

declare(strict_types=1);

namespace Modules\Progress\Providers;

use Illuminate\Support\Facades\Event;
use Modules\Core\Providers\ModuleServiceProvider;
use Modules\Progress\Events\CourseCompleted;
use Modules\Progress\Events\LessonCompleted;
use Modules\Progress\Listeners\EvaluateCourseProgress;
use Modules\Progress\Listeners\LogCourseCompletion;

class ProgressServiceProvider extends ModuleServiceProvider
{
    protected function moduleName(): string
    {
        return 'Progress';
    }

    protected function modulePath(): string
    {
        return dirname(__DIR__);
    }

    public function boot(): void
    {
        parent::boot();

        // ربط الأحداث بالمستمعين
        Event::listen(LessonCompleted::class, EvaluateCourseProgress::class);
        Event::listen(CourseCompleted::class, LogCourseCompletion::class);
    }
}
