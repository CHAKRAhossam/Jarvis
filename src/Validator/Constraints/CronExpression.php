<?php

namespace App\Validator\Constraints;

use Symfony\Component\Validator\Constraint;

/**
 * @Annotation
 */
class CronExpression extends Constraint
{
    public $message = 'The cron expression "{{ string }}" is not valid. Please provide a valid cron expression.';
}
