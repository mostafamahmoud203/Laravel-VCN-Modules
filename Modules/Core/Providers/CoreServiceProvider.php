<?php

declare(strict_types=1);

namespace Modules\Core\Providers;

class CoreServiceProvider extends ModuleServiceProvider
{
    protected function moduleName(): string
    {
        return 'Core';
    }

    protected function modulePath(): string
    {
        return dirname(__DIR__);
    }
}
