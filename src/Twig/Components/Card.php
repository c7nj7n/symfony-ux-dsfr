<?php

declare(strict_types=1);

namespace SymfonyUxDsfr\Twig\Components;

use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Symfony\UX\TwigComponent\Attribute\ExposeInTemplate;
use Symfony\UX\TwigComponent\Attribute\PreMount;

#[AsTwigComponent]
class Card
{
    #[ExposeInTemplate]
    public ?string $href = null;
    #[ExposeInTemplate]
    public ?string $card_header = null;
    #[ExposeInTemplate]
    public string $card_header_alt = '';
    #[ExposeInTemplate]
    public string $link_type = 'fr-enlarge-link';

    #[ExposeInTemplate]
    public bool $horizontal = false;

    #[ExposeInTemplate]
    public bool $download = false;
    #[ExposeInTemplate]
    public ?string $file_size = null;
    #[ExposeInTemplate]
    public ?string $file_type = null;
    #[ExposeInTemplate]
    public string $title_markup = 'h3';
    #[ExposeInTemplate]
    public string $desc_markup = 'p';
    #[ExposeInTemplate]
    public ?array $tags = null;
    #[ExposeInTemplate]
    private bool $has_card_start = false;
    #[ExposeInTemplate]
    private bool $has_card_end = false;
    #[ExposeInTemplate]
    public ?string $card_start_details = null;
    #[ExposeInTemplate]
    public ?string $card_end_details = null;
    #[ExposeInTemplate]
    public ?string $card_start_details_icon = null;
    #[ExposeInTemplate]
    public ?string $card_end_details_icon = null;

    #[PreMount]
    public function preMount(array $data): array
    {
        $resolver = new OptionsResolver();
        $resolver->setIgnoreUndefined();
        $defaultType = 'fr-enlarge-link';
        $defaultType .= (isset($data['horizontal']) ? ' fr-card--horizontal' : '');
        $defaultType .= (isset($data['download']) ? ' fr-card--download' : '');
        $resolver->setDefaults([
            'link_type' => $defaultType,
            'title_markup' => 'h3',
            'desc_markup' => 'p',
            'file_size' => null,
            'file_type' => null,
            'card_header' => null,
            'card_header_alt' => '',
            'href' => null,
            'horizontal' => false,
            'download' => false,
            'tags' => [],
            'card_start_details' => null,
            'card_end_details' => null,
            'card_start_details_icon' => null,
            'card_end_details_icon' => null,
        ]);
        $resolver->setAllowedValues('title_markup', ['h2', 'h3', 'h4', 'h5', 'h6']);
        $resolver->setAllowedValues('desc_markup', ['p', 'div']);
        $resolver->setAllowedTypes('tags', ['null', 'array'])
            ->setAllowedTypes('file_size', ['null', 'string'])
            ->setAllowedTypes('file_type', ['null', 'string'])
            ->setAllowedTypes('card_header', ['null', 'string'])
            ->setAllowedTypes('card_header_alt', ['string'])
            ->setAllowedTypes('href', ['null', 'string'])
            ->setAllowedTypes('horizontal', ['bool'])
            ->setAllowedTypes('download', ['bool'])
            ->setAllowedTypes('link_type', ['string'])
            ->setAllowedTypes('card_start_details', ['null', 'string'])
            ->setAllowedTypes('card_end_details', ['null', 'string'])
            ->setAllowedTypes('card_start_details_icon', ['null', 'string'])
            ->setAllowedTypes('card_end_details_icon', ['null', 'string']);

        $resolved = $resolver->resolve($data) + $data;
        $this->has_card_start = $resolved['tags'] !== null && \count($resolved['tags']) > 0 || $resolved['card_start_details'] !== null;
        $this->has_card_end = $resolved['file_size'] !== null || $resolved['file_type'] !== null || $resolved['card_end_details'] !== null;
        return $resolved;
    }

    public function hasCardStart(): bool
    {
        return $this->has_card_start;
    }

    public function hasCardEnd(): bool
    {
        return $this->has_card_end;
    }
}
