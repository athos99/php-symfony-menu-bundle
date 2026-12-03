<?php

declare(strict_types=1);

namespace EtatGeneve\MenuBundle;

class ConfigMenu extends Menu
{
    /**
     * @param array<string,array{label?:string,route?:string,route_params?:array<string,mixed>,url?:string,options?:array<string,mixed>,items?:array<string,array{label?:string,route?:string,route_params?:array<string,mixed>,url?:string,options?:array<string,mixed>}>}> $items
     */
    public function __construct(MenuTwig $menuTwig, string $menuName, array $items)
    {
        parent::__construct($menuTwig);

        foreach ($items as $id => $data) {
            $subItems = [];
            foreach ($data['items'] ?? [] as $subId => $subData) {
                $subItems[] = $this->makeItem((string) $subId, $subData);
            }
            $this->menuTwig->addItem($menuName, $this->makeItem((string) $id, $data, $subItems));
        }
    }

    /**
     * @param array{label?:string,route?:string,route_params?:array<string,mixed>,url?:string,options?:array<string,mixed>} $data
     * @param MenuItem[]                                                                                                    $subItems
     */
    private function makeItem(string $id, array $data, array $subItems = []): MenuItem
    {
        $options = $data['options'] ?? [];
        if (isset($data['url'])) {
            $options['url'] = $data['url'];
        }

        return new MenuItem(
            $id,
            $data['label'] ?? null,
            $data['route'] ?? null,
            $data['route_params'] ?? [],
            $options,
            $subItems,
        );
    }
}
