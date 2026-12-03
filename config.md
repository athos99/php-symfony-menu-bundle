# A Symfony bundle to dynamically manage menus.

See [documentation.md](documentation.md) for full documentation with examples.

## Config

You can statically declare one or more menus in your yaml configuration. Each menu
corresponds to a class extending `EtatGeneve\MenuBundle\Menu`:

```
---
# config/packages/menu.yaml
menu:
  menus:
    main:
      class: App\Menu\Menu
    admin:
      class: App\Menu\MenuAdmin
...
```

Each menu class is registered as a service (`menu.<name>`) and can be injected in a
controller through the `Menu` base class.

You may also declare items directly in the configuration, without a class:

```
---
menu:
  menus:
    main:
      items:
        homepage:
          label: Home
          route: homepage
        about:
          label: About
          route: about
        external:
          label: ge.ch
          url: https://ge.ch
...
```

## Usage

### From a controller

Inject the `Menu` base class (or a specific menu service) and use its `menuTwig`
property:

```php
use EtatGeneve\MenuBundle\Menu;

class BaseController extends AbstractController
{
    public function __construct(private Menu $menu)
    {
    }

    public function index(): Response
    {
        $this->menu->menuTwig->addItem(
            'redaction_right',
            new MenuItem('idConnexion', 'Hello', 'info')
        );

        return $this->render('index.html.twig');
    }
}
```

### From a twig view

The `MenuTwig` extension is automatically registered and provides the following
functions:

```
getMenuItems(name)          : MenuItem[]
getMenuSubItems(item)       : MenuItem[]|null
getMenuOptions(name)        : array
isMenuItemActive(item)      : bool
isUrlMenuItemActive(item)   : bool
addMenuItem(name, item)     : MenuTwig
newMenuItem(id, label, route, routeParams, options, subItems) : MenuItem
```

Example:

```twig
<ul class="navbar-nav">
  {% for item in getMenuItems('redaction_left') %}
    <li class="nav-item {{ getMenuSubItems(item) ? 'dropdown' : '' }}">
      {% if getMenuSubItems(item) %}
        <a class="nav-link dropdown-toggle" href="#">{{ item.label|raw }}</a>
        <ul class="dropdown-menu">
          {% for subItem in getMenuSubItems(item) %}
            <li>
              <a class="dropdown-item {{ isMenuItemActive(subItem) ? 'active' : '' }}"
                 href="{{ subItem.url }}">{{ subItem.label|raw }}</a>
            </li>
          {% endfor %}
        </ul>
      {% else %}
        <a href="{{ item.url }}" class="nav-link {{ isMenuItemActive(item) ? 'active' : '' }}">
          {{ item.label|raw }}
        </a>
      {% endif %}
    </li>
  {% endfor %}
</ul>
```