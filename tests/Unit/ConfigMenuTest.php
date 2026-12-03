<?php

declare(strict_types=1);

namespace EtatGeneve\MenuBundle\Tests\Unit;

use EtatGeneve\MenuBundle\ConfigMenu;
use EtatGeneve\MenuBundle\MenuTwig;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class ConfigMenuTest extends TestCase
{
    private function createMenuTwig(): MenuTwig
    {
        $urlGenerator = $this->createStub(UrlGeneratorInterface::class);
        $urlGenerator->method('generate')->willReturnCallback(
            static fn (string $route, array $params = []): string => '/' . $route
        );

        return new MenuTwig($urlGenerator, new RequestStack());
    }

    public function testConfigMenuBuildsItems(): void
    {
        $menuTwig = $this->createMenuTwig();
        $items = [
            'homepage' => ['label' => 'Home', 'route' => 'homepage'],
            'external' => ['label' => 'ge.ch', 'url' => 'https://ge.ch'],
            'admin' => [
                'label' => 'Administration',
                'items' => [
                    'admin_page' => ['label' => 'Information', 'route' => 'admin_page'],
                ],
            ],
        ];

        new ConfigMenu($menuTwig, 'main', $items);

        $built = $menuTwig->getMenuItems('main');
        self::assertCount(3, $built);
        self::assertSame('/homepage', $built['Home']->url);
        self::assertSame('https://ge.ch', $built['ge.ch']->url);
        self::assertCount(1, $built['Administration']->subItems ?? []);
        $subItems = $built['Administration']->subItems;
        self::assertNotnull($subItems);
        self::assertSame('/admin_page', $subItems[0]->url);
    }

    public function testConfigMenuWithRouteParamsAndOptions(): void
    {
        $menuTwig = $this->createMenuTwig();
        $items = [
            'user' => [
                'label' => 'User',
                'route' => 'user_show',
                'route_params' => ['id' => 42],
                'options' => ['activeRoutes' => ['user_edit']],
            ],
        ];

        new ConfigMenu($menuTwig, 'main', $items);

        $built = $menuTwig->getMenuItems('main');
        self::assertSame('/user_show', $built['User']->url);
        self::assertSame(['activeRoutes' => ['user_edit']], $built['User']->options);
    }
}
