<?php

declare(strict_types=1);

namespace SymfonyUxDsfr\Tests;

use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Bundle\TwigBundle\TwigBundle;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Kernel;
use Symfony\UX\TwigComponent\TwigComponentBundle;
use SymfonyUxDsfr\SymfonyUxDsfrBundle;

/** The smallest application that renders the bundle's components */
class TestKernel extends Kernel
{
    use MicroKernelTrait;

    public function registerBundles(): iterable
    {
        yield new FrameworkBundle();
        yield new TwigBundle();
        yield new TwigComponentBundle();
        yield new SymfonyUxDsfrBundle();
    }

    public function getProjectDir(): string
    {
        return \dirname(__DIR__);
    }

    public function getCacheDir(): string
    {
        return sys_get_temp_dir().'/symfony-ux-dsfr-tests/cache/'.$this->environment;
    }

    public function getLogDir(): string
    {
        return sys_get_temp_dir().'/symfony-ux-dsfr-tests/log';
    }

    protected function configureContainer(ContainerConfigurator $container): void
    {
        $container->extension('framework', [
            'secret' => 'test',
            'test' => true,
            'assets' => true,
            'translator' => ['default_path' => '%kernel.project_dir%/tests/translations'],
            'http_method_override' => false,
        ]);
        $container->extension('twig', ['default_path' => '%kernel.project_dir%/tests/templates']);
        $container->extension('twig_component', ['anonymous_template_directory' => 'components/']);
        $container->extension('dsfr', ['dsfr_integration_mode' => 'none']);
    }
}
