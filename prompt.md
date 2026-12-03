créer un bundle pour symfony. Ce bundle permet de gérér dynamiquement des menus en php depuis un controller ou depuis une vue twig.
Il permet aussi de configurer un ou plusieurs menus de manière statique. Chaque menu correspond à une class statique.

Tu t'inspireras du projet du répertoire /home/user/www/php-symfony-base/ pour créer ce bundle.

La class MenuBase de /home/user/www/php-symfony-base/src/Menu/MenuBase.php contient la base de la définition d'un menu.

/home/user/www/php-symfony-base/src/Menu/Menu.php et /home/user/www/php-symfony-base/src/Menu/MenuAdmin.php sont des exemples de deux menu utilisés dans certaines pages.

Un controller utilisera un menu de cette façon:
```
# /home/user/www/php-symfony-base/src/Controller/BaseController.php
class BaseController extends AbstractController
{
    public MenuTwig $menuTwig;
    protected LoggerInterface $logger;

    public function __construct(MenuBase $menu, LoggerInterface $applicationLogger)
    {
        $this->menuTwig = $menu->menuTwig;
        $this->logger = $applicationLogger;
    }
```

La class MenuItem de /home/user/www/php-symfony-base/src/Menu/MenuItem.php est la base d'un item d'un menu. Un item peu contenir un label et un lien, ou pointer sur un autre sous-menu.


la class MenuTwig de /home/user/www/php-symfony-base/src/Menu/MenuTwig.php est dédiée à twig. Elle déclar des fonctions qu'une page twig peut utiliser.
Elle est automatiquement chargée par symfony.


/home/user/www/php-symfony-base/templates/base.html.twig est une vue qui contient un exemple d'utilisation du menu, elle pourra servir d'exemple.

Je veux que le bundle php-symfony-menu soit créer dans ce directory. Pour la structure tu pourra t'inspirer de /home/user/www/php-symfony-response-headers-bundle pour la structure.

Ce bundle sera disponnible sous republique-et-canton-de-geneve/menu-bundle

