<?php

declare(strict_types=1);

namespace Modules\Users\Providers;

use Modules\Core\Providers\ModuleServiceProvider;

class UsersServiceProvider extends ModuleServiceProvider
{
    protected function moduleName(): string
    {
        return 'Users';
    }

    protected function modulePath(): string
    {
        return dirname(__DIR__);
    }
}