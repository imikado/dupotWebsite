<?php

namespace MyWebsite\Pages;

use Dupot\StaticGenerationFramework\Page\PageAbstract;
use Dupot\StaticGenerationFramework\Page\PageInterface;
use MyWebsite\Components\GameListComponent;
use MyWebsite\Components\NavComponent;
use MyWebsite\Components\PageHeaderComponent;

class GamesPage extends PageAbstract implements PageInterface
{

    const FILENAME = 'games.html';

    public function getFilename(): string
    {
        return self::FILENAME;
    }

    public function render(): string
    {

        return $this->renderLayoutWithParamList(
            __DIR__ . '/layout/default.php',
            [
                'nav' => new NavComponent($this->getFilename()),
                'contentList' => [
                    new PageHeaderComponent('Jeux', 'Mes jeux en pixel art, faits avec Godot. Ils se jouent dans le navigateur sur itch.io ou s\'installent sous Linux, et le code est sur GitHub.'),
                    new GameListComponent()
                ]
            ]
        );
    }
}
