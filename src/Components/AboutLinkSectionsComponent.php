<?php

namespace MyWebsite\Components;

use Dupot\StaticGenerationFramework\Component\ComponentAbstract;
use Dupot\StaticGenerationFramework\Component\ComponentInterface;

// regroupe les listes de liens (sites, participations...) dans une même section
class AboutLinkSectionsComponent extends ComponentAbstract implements ComponentInterface
{
    protected $componentList;

    public function __construct(array $componentList)
    {
        $this->componentList = $componentList;
    }

    public function render(): string
    {
        $html = '';
        foreach ($this->componentList as $componentLoop) {
            $html .= $componentLoop->render();
        }

        return '<section class="about-row"><h2>Ailleurs</h2><div class="about-links">' . $html . '</div></section>';
    }
}
