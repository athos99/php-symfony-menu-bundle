<?php

declare(strict_types=1);

namespace EtatGeneve\MenuBundle;

class Menu
{
    public MenuTwig $menuTwig;

    public function __construct(MenuTwig $menuTwig)
    {
        $this->menuTwig = $menuTwig;
    }
}
