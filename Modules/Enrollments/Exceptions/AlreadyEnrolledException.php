<?php

declare(strict_types=1);

namespace Modules\Enrollments\Exceptions;

use Exception;

class AlreadyEnrolledException extends Exception
{
    protected $message = 'المستخدم مشترك بالفعل في هذا الكورس.';
}
