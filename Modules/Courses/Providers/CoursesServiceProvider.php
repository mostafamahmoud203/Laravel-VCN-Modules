<?php

declare(strict_types=1);

namespace Modules\Courses\Providers;

use Modules\Core\Providers\ModuleServiceProvider;

class CoursesServiceProvider extends ModuleServiceProvider
{
    protected function moduleName(): string
    {
        return 'Courses';
    }

    protected function modulePath(): string
    {
        return dirname(__DIR__);
    }
}
