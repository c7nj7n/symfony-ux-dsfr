<?php

declare(strict_types=1);

namespace SymfonyUxDsfr\Twig\Components;

use Symfony\Component\OptionsResolver\Options;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Symfony\UX\TwigComponent\Attribute\ExposeInTemplate;
use Symfony\UX\TwigComponent\Attribute\PreMount;

#[AsTwigComponent]
class Summary
{
    private static int $count = 0;

    #[ExposeInTemplate]
    public ?string $title = null; // "Sommaire" by default

    #[ExposeInTemplate]
    public string $titleTag = 'p'; // p, or the heading level the page needs

    #[ExposeInTemplate]
    public ?string $id = null; // prefix of the ids (title), unique by default

    /** @var list<array{label: string, href: string, items?: list<array{label: string, href: string}>}> */
    #[ExposeInTemplate]
    public array $items = []; // the anchors, one nested level; the content block otherwise

    #[PreMount]
    public function preMount(array $data): array
    {
        $resolver = new OptionsResolver();
        $resolver->setIgnoreUndefined(true);
        $resolver->setDefaults([
            'title' => null,
            'titleTag' => 'p',
            'id' => null,
            'items' => [],
        ]);
        $resolver->setAllowedTypes('title', ['null', 'string']);
        $resolver->setAllowedValues('titleTag', ['p', 'h2', 'h3', 'h4', 'h5', 'h6']);
        $resolver->setAllowedTypes('id', ['null', 'string']);
        $resolver->setAllowedTypes('items', 'array');
        $resolver->setNormalizer('id', static fn (Options $options, ?string $id) => $id ?? 'fr-summary-'.++self::$count);

        return $resolver->resolve($data) + $data;
    }
}
