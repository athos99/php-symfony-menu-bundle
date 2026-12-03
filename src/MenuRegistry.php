<?php

namespace EtatGeneve\MenuBundle;

class MenuRegistry
{
    /**
     * @var array<string,string>
     */
    private array $menus;

    /**
     * @param array<string,string> $menus map of menu name => service id
     */
    public function __construct(array $menus = [])
    {
        $this->menus = $menus;
    }

    /**
     * @return array<string,string>
     */
    public function getMenus(): array
    {
        return $this->menus;
    }

    public function hasMenu(string $name): bool
    {
        return isset($this->menus[$name]);
    }

    public function getMenuServiceId(string $name): ?string
    {
        return $this->menus[$name] ?? null;
    }
}
