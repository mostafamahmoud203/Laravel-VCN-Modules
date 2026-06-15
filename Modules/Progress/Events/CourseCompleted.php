<?php

declare(strict_types=1);

namespace Modules\Progress\Events;

use Modules\Courses\Models\Course;
use Modules\Users\Models\User;

class CourseCompleted
{
    public function __construct(
        public User $user,
        public Course $course,
    ) {
    }
}
