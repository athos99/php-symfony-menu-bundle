<?php

namespace EtatGeneve\MenuBundle;

use Symfony\Component\Config\Definition\Builder\ArrayNodeDefinition;
use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

class MenuBundle extends AbstractBundle
{
    /**
     * @param array{menus?:array<string,array{class?:string,items?:array<string,array{label?:string,route?:string,route_params?:array<string,mixed>,url?:string,options?:array<string,mixed>,items?:array<string,array{label?:string,route?:string,route_params?:array<string,mixed>,url?:string,options?:array<string,mixed>}>}>}>} $config
     **/
    public function loadExtension(array $config, ContainerConfigurator $containerConfigurator, ContainerBuilder $containerBuilder): void
    {
        $services = $containerConfigurator->services();

        // The twig extension holding the menus, available to twig templates.
        $services->set('menu.twig', MenuTwig::class)
            ->args([
                '$urlGenerator' => service('router'),
                '$requestStack' => service('request_stack'),
            ])
            ->tag('twig.extension')
        ;

        // The base menu, usable from a controller.
        $services->set(Menu::class, Menu::class)
            ->args(['$menuTwig' => service('menu.twig')])
        ;

        // Register each statically configured menu as a service.
        $menuServices = [];
        foreach ($config['menus'] ?? [] as $name => $menuConfig) {
            $id = 'menu.' . $name;
            $class = $menuConfig['class'] ?? null;
            if (null !== $class) {
                $services->set($id, $class)
                    ->autowire(true)
                    ->args(['$menuTwig' => service('menu.twig')])
                ;
            } elseif (isset($menuConfig['items'])) {
                // Menu declared directly in the configuration, without a class.
                $services->set($id, ConfigMenu::class)
                    ->args([
                        '$menuTwig' => service('menu.twig'),
                        '$menuName' => $name,
                        '$items' => $menuConfig['items'],
                    ])
                ;
            } else {
                continue;
            }
            $menuServices[$name] = $id;
        }

        // Registry mapping menu names to their service id.
        $services->set(MenuRegistry::class, MenuRegistry::class)
            ->args(['$menus' => $menuServices])
        ;
    }

    public function configure(DefinitionConfigurator $definition): void
    {
        /**
         * @var ArrayNodeDefinition
         */
        $root = $definition->rootNode();
        $root
            ->children()
                ->arrayNode('menus')
                    ->useAttributeAsKey('name')
                    ->arrayPrototype()
                        ->children()
                            ->scalarNode('class')->end()
                            ->arrayNode('items')
                                ->useAttributeAsKey('name')
                                ->arrayPrototype()
                                    ->children()
                                        ->scalarNode('label')->end()
                                        ->scalarNode('route')->end()
                                        ->arrayNode('route_params')
                                            ->useAttributeAsKey('name')
                                            ->scalarPrototype()->end()
                                        ->end()
                                        ->scalarNode('url')->end()
                                        ->arrayNode('options')
                                            ->variablePrototype()->end()
                                        ->end()
                                        ->arrayNode('items')
                                            ->useAttributeAsKey('name')
                                            ->arrayPrototype()
                                                ->children()
                                                    ->scalarNode('label')->end()
                                                    ->scalarNode('route')->end()
                                                    ->arrayNode('route_params')
                                                        ->useAttributeAsKey('name')
                                                        ->scalarPrototype()->end()
                                                    ->end()
                                                    ->scalarNode('url')->end()
                                                    ->arrayNode('options')
                                                        ->variablePrototype()->end()
                                                    ->end()
                                                ->end()
                                            ->end()
                                        ->end()
                                    ->end()
                                ->end()
                            ->end()
                        ->end()
                    ->end()
                ->end()
            ->end()
        ;
    }
}
