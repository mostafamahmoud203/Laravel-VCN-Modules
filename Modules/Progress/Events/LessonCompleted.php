<?php

declare(strict_types=1);

namespace Modules\Progress\Events;

use Modules\Lessons\Models\Lesson;
use Modules\Users\Models\User;

class LessonCompleted
{
    public function __construct(
        public User $user,
        public Lesson $lesson,
    ) {
    }
}
