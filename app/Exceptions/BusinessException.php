<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Business-rule failure whose message is safe to show to the user.
 * Never throw this for database or third-party errors.
 */
class BusinessException extends RuntimeException
{
}
