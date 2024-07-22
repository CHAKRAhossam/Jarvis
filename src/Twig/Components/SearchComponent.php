<?php
// src/Twig/Components/Alert.php
namespace App\Twig\Components;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent('search')]
class SearchComponent
{
    public string $type = 'container';
    public array $columns = [];
}