<?php

declare(strict_types=1);

namespace SymfonyUxDsfr\Twig\Components;

use Symfony\Component\OptionsResolver\Options;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Symfony\UX\TwigComponent\Attribute\ExposeInTemplate;
use Symfony\UX\TwigComponent\Attribute\PreMount;

#[AsTwigComponent]
class Segmented
{
    #[ExposeInTemplate]
    public string $legend; // required by the DSFR, even when noLegend hides it

    #[ExposeInTemplate]
    public string $name; // shared by the radios

    /** @var list<array{label: string, value: string, id: string, icon: ?string, disabled: bool}> */
    #[ExposeInTemplate]
    public array $elements; // each element: ['label' => '...', 'value' => '...', 'id' => null, 'icon' => null, 'disabled' => false]

    #[ExposeInTemplate]
    public string $value; // value of the checked element, the first enabled one by default: the DSFR wants one checked

    #[ExposeInTemplate]
    public string $id;

    #[ExposeInTemplate]
    public ?string $hint = null; // not shown with legendInline, as in the DSFR

    #[ExposeInTemplate]
    public string $size = 'md';

    #[ExposeInTemplate]
    public bool $legendInline = false;

    #[ExposeInTemplate]
    public bool $noLegend = false; // keeps the legend for screen readers only

    /** @var array<string, scalar|null> */
    #[ExposeInTemplate]
    public array $inputAttributes = []; // extra attributes of every radio (data-*, form…)

    #[PreMount]
    public function preMount(array $data): array
    {
        $resolver = new OptionsResolver();
        $resolver->setIgnoreUndefined();
        $resolver->setRequired(['legend', 'name', 'elements']);
        $resolver->setDefaults([
            'value' => null,
            'id' => static fn (Options $options): string => 'segmented-'.rand(),
            'hint' => null,
            'size' => 'md',
            'legendInline' => false,
            'noLegend' => false,
            'inputAttributes' => [],
        ]);
        $resolver->setAllowedTypes('legend', 'string');
        $resolver->setAllowedTypes('name', 'string');
        $resolver->setAllowedTypes('elements', 'array[]');
        $resolver->setAllowedTypes('value', ['null', 'string', 'int']);
        $resolver->setAllowedTypes('id', 'string');
        $resolver->setAllowedTypes('hint', ['null', 'string']);
        $resolver->setAllowedTypes('inputAttributes', 'array');
        $resolver->setAllowedValues('size', ['sm', 'md']);
        $resolver->setAllowedValues('elements', static fn (array $elements): bool => [] !== $elements);
        $resolver->setNormalizer('elements', static fn (Options $options, array $elements): array => self::resolveElements($elements, $options['id']));
        $resolver->setNormalizer('value', static fn (Options $options, int|string|null $value): string => (string) ($value ?? self::firstEnabledValue($options['elements'])));

        return $resolver->resolve($data) + $data;
    }

    /**
     * @param array<array<string, mixed>> $elements
     *
     * @return list<array<string, mixed>>
     */
    private static function resolveElements(array $elements, string $id): array
    {
        $resolver = new OptionsResolver();
        $resolver->setRequired(['label', 'value']);
        $resolver->setDefaults(['id' => null, 'icon' => null, 'disabled' => false]);
        $resolver->setAllowedTypes('label', 'string');
        $resolver->setAllowedTypes('value', ['string', 'int']);
        $resolver->setAllowedTypes('id', ['null', 'string']);
        $resolver->setAllowedTypes('icon', ['null', 'string']);
        $resolver->setAllowedTypes('disabled', 'bool');
        $resolver->setNormalizer('value', static fn (Options $options, int|string $value): string => (string) $value);

        $resolved = [];
        foreach (array_values($elements) as $index => $element) {
            $element = $resolver->resolve($element);
            $element['id'] ??= $id.'-'.($index + 1);
            $resolved[] = $element;
        }

        return $resolved;
    }

    /** @param list<array<string, mixed>> $elements */
    private static function firstEnabledValue(array $elements): string
    {
        foreach ($elements as $element) {
            if (!$element['disabled']) {
                return $element['value'];
            }
        }

        return $elements[0]['value'];
    }
}
