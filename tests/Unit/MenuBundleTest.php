<?php

namespace EtatGeneve\MenuBundle\Tests\Unit;

use EtatGeneve\MenuBundle\MenuBundle;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;
use Symfony\Component\Config\Definition\Loader\DefinitionFileLoader;
use Symfony\Component\Config\Definition\Processor;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\DependencyInjection\Loader\PhpFileLoader;

class MenuBundleTest extends TestCase
{
    private MenuBundle $menuBundle;

    public function setUp(): void
    {
        $this->menuBundle = new MenuBundle();
    }

    public function testLoadExtension(): void
    {
        $config = ['menus' => []];
        $containerBuilder = new ContainerBuilder();
        $phpFileLoader = new PhpFileLoader($containerBuilder, new FileLocator(__DIR__ . '/../Resources/config'));
        $instanceOf = [];
        $containerConfigurator = new ContainerConfigurator($containerBuilder, $phpFileLoader, $instanceOf, 'xx', 'xx');
        $this->menuBundle->loadExtension($config, $containerConfigurator, $containerBuilder);
        $this->expectNotToPerformAssertions();
    }

    public function testConfigure(): void
    {
        $treeBuilder = new TreeBuilder('menu');
        $fileLocator = new FileLocator();
        $defintionLoader = new DefinitionFileLoader($treeBuilder, $fileLocator);
        $definition = new DefinitionConfigurator($treeBuilder, $defintionLoader, '', '');
        $this->menuBundle->configure($definition);
        $node = $definition->rootNode()->getNode(true);
        $processor = new Processor();
        $processor->process($node, [
            0 => [
                'menus' => [
                    'main' => ['class' => 'App\\Menu\\Menu'],
                    'admin' => [
                        'items' => [
                            'homepage' => ['label' => 'Home', 'route' => 'homepage'],
                            'external' => ['label' => 'ge.ch', 'url' => 'https://ge.ch'],
                        ],
                    ],
                ],
            ],
        ]);
        $this->expectNotToPerformAssertions();
    }
}
