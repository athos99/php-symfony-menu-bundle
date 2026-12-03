<?php

namespace EtatGeneve\MenuBundle\Tests\Unit;

use EtatGeneve\MenuBundle\MenuItem;
use EtatGeneve\MenuBundle\MenuTwig;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class MenuTwigTest extends TestCase
{
    private function createMenuTwig(?Request $request = null): MenuTwig
    {
        $urlGenerator = $this->createStub(UrlGeneratorInterface::class);
        $urlGenerator->method('generate')->willReturnCallback(
            static fn (string $route, array $params = []): string => '/' . $route
        );

        $requestStack = new RequestStack();
        if ($request instanceof Request) {
            $requestStack->push($request);
        }

        return new MenuTwig($urlGenerator, $requestStack);
    }

    public function testAddAndGetItems(): void
    {
        $menuTwig = $this->createMenuTwig();
        $menuTwig->addItem('main', new MenuItem('homepage', 'Home', 'homepage'));
        $items = $menuTwig->getMenuItems('main');
        self::assertCount(1, $items);
        self::assertArrayHasKey('Home', $items);
        self::assertSame('/homepage', $items['Home']->url);
    }

    public function testGetItem(): void
    {
        $menuTwig = $this->createMenuTwig();
        $menuTwig->addItem('main', new MenuItem('homepage', 'Home', 'homepage'));
        $item = $menuTwig->getItem('main', 'Home');
        self::assertInstanceOf(MenuItem::class, $item);
        self::assertFalse($menuTwig->getItem('main', 'unknown'));
    }

    public function testSubItemsUrlResolved(): void
    {
        $menuTwig = $this->createMenuTwig();
        $sub = new MenuItem('admin_page', 'Information', 'admin_page');
        $menuTwig->addItem('main', new MenuItem('admin', 'Administration', null, [], [], [$sub]));
        self::assertSame('/admin_page', $sub->url);
    }

    public function testNewItem(): void
    {
        $menuTwig = $this->createMenuTwig();
        $item = $menuTwig->newItem('id', 'Label', 'route');
        self::assertInstanceOf(MenuItem::class, $item);
        self::assertSame('Label', $item->label);
    }

    public function testIsMenuItemActiveByRoute(): void
    {
        $request = new Request();
        $request->attributes->set('_route', 'homepage');
        $menuTwig = $this->createMenuTwig($request);
        $item = new MenuItem('homepage', 'Home', 'homepage');
        self::assertTrue($menuTwig->isMenuItemActive($item));
        self::assertFalse($menuTwig->isMenuItemActive(new MenuItem('other', 'Other', 'other')));
    }

    public function testIsMenuItemActiveByActiveRoutes(): void
    {
        $request = new Request();
        $request->attributes->set('_route', 'admin_page');
        $menuTwig = $this->createMenuTwig($request);
        $item = new MenuItem('admin', 'Admin', 'other', [], ['activeRoutes' => ['admin_page', 'admin_parameter']]);
        self::assertTrue($menuTwig->isMenuItemActive($item));
    }

    public function testIsUrlMenuItemActive(): void
    {
        $request = new Request([], [], [], [], [], ['REQUEST_URI' => '/homepage']);
        $menuTwig = $this->createMenuTwig($request);
        $item = new MenuItem('homepage', 'Home', 'homepage');
        $item->url = '/homepage';
        self::assertTrue($menuTwig->isUrlMenuItemActive($item));
        $item->url = '/other';
        self::assertFalse($menuTwig->isUrlMenuItemActive($item));
    }

    public function testGetMenuOptions(): void
    {
        $menuTwig = $this->createMenuTwig();
        self::assertSame([], $menuTwig->getMenuOptions('unknown'));
    }

    public function testGetFunctions(): void
    {
        $menuTwig = $this->createMenuTwig();
        $functions = $menuTwig->getFunctions();
        self::assertCount(7, $functions);
    }
}
