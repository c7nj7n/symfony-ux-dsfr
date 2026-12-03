<?php

declare(strict_types=1);

namespace SymfonyUxDsfr\Twig\Components\Chart;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

/** DSFR Chart lines, one per series */
#[AsTwigComponent(template: '@UxDsfr/components/Chart/chart.html.twig')]
class Line extends AbstractChart
{
    public function getElement(): string
    {
        return 'line-chart';
    }
}
