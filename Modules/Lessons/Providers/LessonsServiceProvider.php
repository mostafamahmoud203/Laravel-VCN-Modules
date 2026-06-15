<?php

declare(strict_types=1);

namespace Modules\Lessons\Providers;

use Modules\Core\Providers\ModuleServiceProvider;

class LessonsServiceProvider extends ModuleServiceProvider
{
    protected function moduleName(): string
    {
        return 'Lessons';
    }

    protected function modulePath(): string
    {
        return dirname(__DIR__);
    }
}
