<?php

declare(strict_types=1);

namespace SymfonyUxDsfr\Twig\Components\Chart;

use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

/** DSFR Chart bars: side by side or stacked, vertical or horizontal */
#[AsTwigComponent(template: '@UxDsfr/components/Chart/chart.html.twig')]
class Bar extends AbstractChart
{
    public bool $stacked = false;
    public bool $horizontal = false;

    public function getElement(): string
    {
        return 'bar-chart';
    }

    public function getChartAttributes(): array
    {
        return $this->flags(['stacked' => $this->stacked, 'horizontal' => $this->horizontal]);
    }

    protected function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['stacked' => false, 'horizontal' => false]);
        $resolver->setAllowedTypes('stacked', 'bool');
        $resolver->setAllowedTypes('horizontal', 'bool');
    }
}
