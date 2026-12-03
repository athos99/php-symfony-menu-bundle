<?php

declare(strict_types=1);

namespace EtatGeneve\MenuBundle\Tests\Unit;

use EtatGeneve\MenuBundle\MenuItem;
use PHPUnit\Framework\TestCase;

class MenuItemTest extends TestCase
{
    public function testMenuItemDefaults(): void
    {
        $item = new MenuItem('id');
        self::assertSame('id', $item->id);
        self::assertSame('id', $item->label);
        self::assertNull($item->route);
        self::assertSame([], $item->routeParams);
        self::assertNull($item->url);
        self::assertSame([], $item->options);
        self::assertSame([], $item->subItems);
    }

    public function testMenuItemValues(): void
    {
        $sub = new MenuItem('sub', 'Sub');
        $item = new MenuItem('id', 'Label', 'route', ['p' => 1], ['url' => 'https://ge.ch'], [$sub]);
        self::assertSame('id', $item->id);
        self::assertSame('Label', $item->label);
        self::assertSame('route', $item->route);
        self::assertSame(['p' => 1], $item->routeParams);
        self::assertSame(['url' => 'https://ge.ch'], $item->options);
        self::assertSame([$sub], $item->subItems);
    }
}
