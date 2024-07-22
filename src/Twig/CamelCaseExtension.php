<?php
namespace App\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

class CamelCaseExtension extends AbstractExtension
{
    public function getFilters()
    {
        return [
            new TwigFilter('camel_case', [$this, 'camelCase']),
        ];
    }

    public function camelCase($string)
    {
        // Remove spaces and capitalize each word
        $str = str_replace(' ', '', ucwords(strtolower($string)));
        // Lowercase the first character
        $str[0] = strtolower($str[0]);
        return $str;
    }
}
