<?php

declare(strict_types=1);

namespace Modules\Progress\Services;

use Modules\Lessons\Models\Lesson;
use Modules\Progress\Events\LessonCompleted;
use Modules\Progress\Models\LessonCompletion;
use Modules\Users\Models\User;

class CompleteLessonService
{
    public function complete(User $user, Lesson $lesson): LessonCompletion
    {
        // firstOrCreate: لو الإنهاء موجود يرجّعه، لو مش موجود يعمله
        $completion = LessonCompletion::firstOrCreate(
            ['user_id' => $user->id, 'lesson_id' => $lesson->id],
            ['completed_at' => now()],
        );

        // نطلق الحدث مرة واحدة بس (أول مرة يتنهى فعلاً)
        if ($completion->wasRecentlyCreated) {
            event(new LessonCompleted($user, $lesson));
        }

        return $completion;
    }
}
