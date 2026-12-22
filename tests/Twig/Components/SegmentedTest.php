<?php

declare(strict_types=1);

namespace SymfonyUxDsfr\Tests\Twig\Components;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\DomCrawler\Crawler;
use SymfonyUxDsfr\Tests\TestKernel;
use Twig\Environment;

/**
 * The segmented control renders the DSFR 1.15 markup.
 *
 * @internal
 *
 * @coversNothing
 */
class SegmentedTest extends KernelTestCase
{
    private const ELEMENTS = "[{label: 'Liste', value: 'list'}, {label: 'Carte', value: 'map'}]";

    public function testSimpleControlIsTheOfficialMarkup(): void
    {
        $fieldset = $this->render('id="s" legend="Affichage" hint="Aide" name="view"')->filter('fieldset');

        self::assertSame(['s', 'fr-segmented'], [$fieldset->attr('id'), $fieldset->attr('class')]);
        self::assertSame('fr-segmented__legend', $fieldset->filter('legend')->attr('class'));
        self::assertStringStartsWith('Affichage', $fieldset->filter('legend')->text());
        self::assertSame('Aide', $fieldset->filter('legend > span.fr-hint-text')->text());
        $elements = $fieldset->filter('fieldset > .fr-segmented__elements > .fr-segmented__element');
        self::assertSame(
            [['radio', 's-1', 'view', 'list', 'fr-label', 's-1', 'Liste'], ['radio', 's-2', 'view', 'map', 'fr-label', 's-2', 'Carte']],
            $elements->each(static function (Crawler $element): array {
                $input = $element->filter('input');
                $label = $element->filter('input ~ label');

                return [$input->attr('type'), $input->attr('id'), $input->attr('name'), $input->attr('value'), $label->attr('class'), $label->attr('for'), $label->text()];
            })
        );
    }

    public function testTheFirstEnabledElementIsCheckedByDefault(): void
    {
        self::assertSame(['list'], $this->checked($this->render('legend="L" name="view"')));
        self::assertSame(['map'], $this->checked($this->render('legend="L" name="view"', "[{label: 'Liste', value: 'list', disabled: true}, {label: 'Carte', value: 'map'}]")));
    }

    public function testValueChecksItsElement(): void
    {
        self::assertSame(['map'], $this->checked($this->render('legend="L" name="view" value="map"')));
        // An integer matches, and an empty value is a value
        $elements = "[{label: 'Toutes', value: ''}, {label: 'Une', value: 1}]";
        self::assertSame(['1'], $this->checked($this->render('legend="L" name="view" :value="1"', $elements)));
        self::assertSame([''], $this->checked($this->render('legend="L" name="view" value=""', $elements)));
    }

    public function testVariants(): void
    {
        $fieldset = $this->render('legend="L" name="view" size="sm" noLegend class="fr-mb-2w" disabled')->filter('fieldset');
        self::assertSame('fr-segmented fr-segmented--sm fr-segmented--no-legend fr-mb-2w', $fieldset->attr('class'));
        self::assertNotNull($fieldset->attr('disabled'));

        // No hint next to an inline legend, as in the DSFR
        $legend = $this->render('legend="L" name="view" hint="Aide" legendInline')->filter('legend');
        self::assertSame(['fr-segmented__legend fr-segmented__legend--inline', 'L'], [$legend->attr('class'), $legend->text()]);
    }

    public function testElementOptionsAndInputAttributes(): void
    {
        $control = $this->render(
            "legend=\"L\" name=\"view\" :inputAttributes=\"{form: 'filters', 'data-submit': true, title: null}\"",
            "[{label: 'Liste', value: 'list', id: 'own'}, {label: 'Carte', value: 'map', icon: 'road-map-line', disabled: true}]"
        );

        self::assertSame(['filters', 'filters'], $control->filter('input[data-submit]:not([title])')->each(static fn (Crawler $input) => $input->attr('form')));
        self::assertCount(1, $control->filter('input#own ~ label[for="own"]'));
        self::assertCount(1, $control->filter('input[disabled][value="map"] ~ label.fr-icon-road-map-line.fr-label'));
        self::assertCount(1, $control->filter('input[disabled]'));
    }

    public function testIdsAreUniqueByDefault(): void
    {
        $ids = [$this->render('legend="L" name="a"'), $this->render('legend="L" name="b"')];

        self::assertNotSame($ids[0]->filter('input')->attr('id'), $ids[1]->filter('input')->attr('id'));
    }

    public function testAControlWithoutElementsIsRefused(): void
    {
        $this->expectExceptionMessage('The option "elements"');
        $this->render('legend="L" name="view"', '[]');
    }

    protected static function getKernelClass(): string
    {
        return TestKernel::class;
    }

    /** @return list<?string> */
    private function checked(Crawler $control): array
    {
        return $control->filter('input[checked]')->each(static fn (Crawler $input) => $input->attr('value'));
    }

    private function render(string $attributes, string $elements = self::ELEMENTS): Crawler
    {
        $twig = self::getContainer()->get('twig');
        \assert($twig instanceof Environment);

        return new Crawler($twig->createTemplate(\sprintf('<twig:UxDsfr:Segmented %s :elements="%s" />', $attributes, $elements))->render());
    }
}
