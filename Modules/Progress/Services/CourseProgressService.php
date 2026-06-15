<?php

declare(strict_types=1);

namespace Modules\Progress\Services;

use Illuminate\Support\Collection;
use Modules\Courses\Models\Course;
use Modules\Enrollments\Models\Enrollment;
use Modules\Lessons\Models\Lesson;
use Modules\Progress\Models\LessonCompletion;
use Modules\Users\Models\User;

class CourseProgressService
{
    // ملخّص تقدّم المستخدم في كل كورساته (للوحة التحكم)
    public function summaryFor(User $user): Collection
    {
        return Enrollment::where('user_id', $user->id)
            ->get()
            ->map(function (Enrollment $enrollment) use ($user) {
                $course = $enrollment->course;

                return [
                    'course' => $course,
                    'total'  => $this->totalLessons($course),
                    'done'   => $this->completedLessons($user, $course),
                ];
            });
    }

    // هل المستخدم خلّص كل دروس الكورس؟ (بيستخدمها الـ Listener)
    public function hasCompletedCourse(User $user, Course $course): bool
    {
        $total = $this->totalLessons($course);

        return $total > 0 && $this->completedLessons($user, $course) === $total;
    }

    private function totalLessons(Course $course): int
    {
        return Lesson::where('course_id', $course->id)->count();
    }

    private function completedLessons(User $user, Course $course): int
    {
        $lessonIds = Lesson::where('course_id', $course->id)->pluck('id');

        return LessonCompletion::where('user_id', $user->id)
            ->whereIn('lesson_id', $lessonIds)
            ->count();
    }
}
