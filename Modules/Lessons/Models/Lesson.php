<?php

declare(strict_types=1);

namespace Modules\Lessons\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Courses\Models\Course;

class Lesson extends Model
{
    protected $fillable = [
        'course_id',
        'title',
        'content',
        'position',
    ];

    // الدرس بتاع كورس واحد — السهم بينزل لتحت (Lessons تعرف Courses)
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
