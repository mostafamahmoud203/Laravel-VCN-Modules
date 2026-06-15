<?php

use App\Providers\AppServiceProvider;

return [
    App\Providers\AppServiceProvider::class,
    Modules\Core\Providers\CoreServiceProvider::class,
    Modules\Users\Providers\UsersServiceProvider::class,
    Modules\Courses\Providers\CoursesServiceProvider::class,
    Modules\Lessons\Providers\LessonsServiceProvider::class,
    Modules\Enrollments\Providers\EnrollmentsServiceProvider::class,
    Modules\Progress\Providers\ProgressServiceProvider::class,
];
