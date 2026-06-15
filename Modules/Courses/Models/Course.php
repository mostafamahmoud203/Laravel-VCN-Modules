<?php

declare(strict_types=1);

namespace Modules\Courses\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
    ];

    // نستخدم الـ slug في الرابط بدل الـ id (أحلى وأوضح)
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
