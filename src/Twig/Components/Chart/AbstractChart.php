<?php

declare(strict_types=1);

namespace SymfonyUxDsfr\Twig\Components\Chart;

use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\TwigComponent\Attribute\ExposeInTemplate;
use Symfony\UX\TwigComponent\Attribute\PreMount;

/**
 * A DSFR Chart web component (@gouvfr/dsfr-chart) with its data as a table in an accordion, the accessible
 * alternative the DSFR asks for. One component per chart type (Chart:Bar, Chart:Line, Chart:Pie) adds its own
 * options; other attributes (selected-palette, unit-tooltip, …) go to the chart as they are.
 */
abstract class AbstractChart
{
    /** @var array<string|int|float> x axis values, or the slices of a pie */
    #[ExposeInTemplate]
    public array $labels = [];

    /** @var array<string|int, array<int|float>> values by series name, one value per label */
    #[ExposeInTemplate]
    public array $series = [];

    #[ExposeInTemplate]
    public string $caption = ''; // the data table's caption

    #[ExposeInTemplate]
    public string $labelsHeader = ''; // the data table's header of the labels column

    #[ExposeInTemplate]
    public bool $table = true;

    #[ExposeInTemplate]
    public string $chartId = '';

    /** The DSFR Chart element: bar-chart, line-chart, pie-chart… */
    abstract public function getElement(): string;

    /**
     * The chart's own attributes from this type's options, e.g. stacked="true".
     *
     * @return array<string, string>
     */
    public function getChartAttributes(): array
    {
        return [];
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return array<string, mixed>
     */
    #[PreMount]
    public function preMount(array $data): array
    {
        $resolver = new OptionsResolver();
        $resolver->setIgnoreUndefined(true);
        $resolver->setDefaults(['labels' => [], 'series' => [], 'caption' => '', 'labelsHeader' => '', 'table' => true, 'chartId' => '']);
        $resolver->setAllowedTypes('labels', 'array');
        $resolver->setAllowedTypes('series', 'array');
        $resolver->setAllowedTypes('caption', 'string');
        $resolver->setAllowedTypes('labelsHeader', 'string');
        $resolver->setAllowedTypes('table', 'bool');
        $resolver->setAllowedTypes('chartId', 'string');
        $resolver->setNormalizer('chartId', static fn ($options, string $id): string => '' !== $id ? $id : 'chart-'.random_int(0, PHP_INT_MAX));
        $this->configureOptions($resolver);

        return $resolver->resolve($data) + $data;
    }

    /** The chart's x attribute: the labels, as one list */
    public function getX(): string
    {
        return $this->json([array_values($this->labels)]);
    }

    /** The chart's y attribute: one list of values per series */
    public function getY(): string
    {
        return $this->json(array_values($this->getSeriesValues()));
    }

    /**
     * Each series' values as a list, by series name: a series keyed by label reads like one given as a list.
     *
     * @return array<string|int, list<int|float>>
     */
    public function getSeriesValues(): array
    {
        return array_map(array_values(...), $this->series);
    }

    /** The chart's name attribute: the series names */
    public function getName(): string
    {
        return $this->json(array_map(strval(...), array_keys($this->series)));
    }

    /** This type's own options */
    protected function configureOptions(OptionsResolver $resolver): void
    {
    }

    /** @param array<mixed> $value */
    protected function json(array $value): string
    {
        return json_encode($value, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    /**
     * Boolean options as the chart's "true" attributes, the false ones left out.
     *
     * @param array<string, bool> $options
     *
     * @return array<string, string>
     */
    protected function flags(array $options): array
    {
        return array_map(static fn (): string => 'true', array_filter($options));
    }
}
