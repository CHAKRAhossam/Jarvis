<?php

namespace App\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

class CronExtension extends AbstractExtension
{
    public function getFilters(): array
    {
        return [
            new TwigFilter('format_cron', [$this, 'formatCron'], ['is_safe' => ['html']]),
        ];
    }

    public function formatCron(string $expression): string
    {
        // Split the cron expression into parts
        $parts = explode(' ', $expression);

        // Check if the cron expression has 5 parts
        if (count($parts) === 5) {
            // Add extra spaces between each part
            $formatted = sprintf('%s&nbsp;&nbsp;&nbsp;%s&nbsp;&nbsp;&nbsp;%s&nbsp;&nbsp;&nbsp;%s&nbsp;&nbsp;&nbsp;%s', $parts[0], $parts[1], $parts[2], $parts[3], $parts[4]);

            return $formatted;
        }

        // Return the original expression if it doesn't have 5 parts
        return str_replace(' ', '&nbsp;&nbsp;&nbsp;', $expression);
    }
}
