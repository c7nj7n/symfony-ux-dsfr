<?php

declare(strict_types=1);

namespace SymfonyUxDsfr\Twig\Components\Chart;

use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

/** DSFR Chart pie: one slice per label, from a single series; fill fills its centre */
#[AsTwigComponent(template: '@UxDsfr/components/Chart/chart.html.twig')]
class Pie extends AbstractChart
{
    public bool $fill = false;

    public function getElement(): string
    {
        return 'pie-chart';
    }

    public function getChartAttributes(): array
    {
        return $this->flags(['fill' => $this->fill]);
    }

    /** The slices are named after the labels */
    public function getName(): string
    {
        return $this->json(array_map(strval(...), array_values($this->labels)));
    }

    protected function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefault('fill', false);
        $resolver->setAllowedTypes('fill', 'bool');
    }
}
