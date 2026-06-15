<?php

declare(strict_types=1);

namespace Modules\Enrollments\Providers;

use Modules\Core\Providers\ModuleServiceProvider;
use Modules\Enrollments\Middleware\EnsureEnrolled;

class EnrollmentsServiceProvider extends ModuleServiceProvider
{
    protected function moduleName(): string
    {
        return 'Enrollments';
    }

    protected function modulePath(): string
    {
        return dirname(__DIR__);
    }

    public function boot(): void
    {
        parent::boot();   // مهم: نشغّل تحميل الـ routes بتاع الأب الأول

        // نعرّف الاسم المختصر 'enrolled' عشان أي وحدة تقدر تستخدمه
        $this->app['router']->aliasMiddleware('enrolled', EnsureEnrolled::class);
    }
}
