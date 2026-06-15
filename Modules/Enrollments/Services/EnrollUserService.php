<?php

declare(strict_types=1);

namespace Modules\Enrollments\Services;

use Modules\Courses\Models\Course;
use Modules\Enrollments\Exceptions\AlreadyEnrolledException;
use Modules\Enrollments\Models\Enrollment;
use Modules\Users\Models\User;

class EnrollUserService
{
    /**
     * يشترك المستخدم في الكورس — مع تطبيق قاعدة «مرة واحدة بس».
     */
    public function enroll(User $user, Course $course): Enrollment
    {
        if ($this->isEnrolled($user, $course)) {
            throw new AlreadyEnrolledException();
        }

        return Enrollment::create([
            'user_id'     => $user->id,
            'course_id'   => $course->id,
            'enrolled_at' => now(),
        ]);
    }

    /**
     * هل المستخدم مشترك في الكورس ده؟
     */
    public function isEnrolled(User $user, Course $course): bool
    {
        return Enrollment::query()
            ->where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->exists();
    }
}
