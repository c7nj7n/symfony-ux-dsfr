<?php

declare(strict_types=1);

namespace SymfonyUxDsfr\Tests\Twig\Components\Chart;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\DomCrawler\Crawler;
use SymfonyUxDsfr\Tests\TestKernel;
use Twig\Environment;

/**
 * The data table under a chart reads every series, whether it is a list or keyed by label.
 *
 * @internal
 *
 * @coversNothing
 */
class ChartTableTest extends KernelTestCase
{
    public function testSeriesKeyedByLabelFillTheTableLikeLists(): void
    {
        $table = $this->render(<<<'TWIG'
            <twig:UxDsfr:Chart:Bar :labels="['BESSAN', 'SETE']" labelsHeader="Commune" :series="{Ouverts: {BESSAN: 3, SETE: 5}, Clos: [1, 2]}" />
            TWIG)->filter('table');

        self::assertSame(['Commune', 'Ouverts', 'Clos'], $table->filter('thead th')->each(static fn (Crawler $cell) => $cell->text()));
        self::assertSame([['BESSAN', '3', '1'], ['SETE', '5', '2']], $table->filter('tbody tr')->each(
            static fn (Crawler $row) => $row->filter('th, td')->each(static fn (Crawler $cell) => $cell->text()),
        ));
    }

    public function testChartGetsTheSameValues(): void
    {
        $chart = $this->render(<<<'TWIG'
            <twig:UxDsfr:Chart:Bar :labels="['BESSAN', 'SETE']" :series="{Ouverts: {BESSAN: 3, SETE: 5}, Clos: [1, 2]}" />
            TWIG)->filter('bar-chart');

        self::assertSame('[[3,5],[1,2]]', $chart->attr('y'));
        self::assertSame('["Ouverts","Clos"]', $chart->attr('name'));
    }

    protected static function getKernelClass(): string
    {
        return TestKernel::class;
    }

    /** The rendered template's HTML */
    private function render(string $template): Crawler
    {
        $twig = self::getContainer()->get('twig');
        \assert($twig instanceof Environment);

        return new Crawler($twig->createTemplate($template)->render());
    }
}
