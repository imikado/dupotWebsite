<?php

namespace MyWebsite\Pages;

use Dupot\StaticGenerationFramework\Page\PageAbstract;
use Dupot\StaticGenerationFramework\Page\PageInterface;
use MyWebsite\Components\NavComponent;
use MyWebsite\Components\PageHeaderComponent;
use MyWebsite\Components\ProjectArticleListComponent;

class ProjectArticlesPage extends PageAbstract implements PageInterface
{
    const FILENAME = 'project_article.html';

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
                    new PageHeaderComponent('Publications', 'Mes articles publiés dans GNU/Linux Magazine, Linux Pratique et Hackable, avec le lien vers chaque article et le code source quand il existe.', 'GNU/Linux Magazine · Linux Pratique · Hackable'),
                    new ProjectArticleListComponent()
                ]
            ]
        );
    }
}
