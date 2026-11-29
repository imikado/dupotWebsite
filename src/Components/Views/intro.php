<?php

use MyWebsite\Pages\ProjectDetailPage;

// sprites des jeux (bandes horizontales recadrées) : largeur, hauteur, nombre d'images
$spriteList = [
    'gordon-attack' => [51, 39, 8],
    'sheep-walk' => [27, 15, 2],
    'trex-walk' => [55, 30, 4],
    'spider-walk' => [38, 26, 5],
    'ant-walk' => [26, 29, 3],
    'moto-ride' => [64, 36, 3],
    'gordon-draw' => [30, 31, 6],
    'canonrex-shoot' => [40, 50, 3],
    'beetle-walk' => [34, 28, 3],
];

$sprite = function (string $name, int $scale) use ($spriteList) {
    list($width, $height, $frameCount) = $spriteList[$name];
    return '<span class="px-sprite" style="--img: url(/images/pixel/' . $name . '.png); --w: ' . $width . '; --h: ' . $height . '; --n: ' . $frameCount . '; --s: ' . $scale . '"></span>';
};

// groupes de personnages : un élément = [sprite, nom, jeu, id du projet]
// ou, pour un personnage à plusieurs animations : ['poses' => [[sprite, pose, jeu, id]...], 'name' => ..., 'role' => ...]
$castGroupList = [
    'Héros & compagnon' => [
        [
            'poses' => [
                ['gordon-draw', 'Dégaine', 'Save the Sheep', 'saveTheSheep'],
                ['moto-ride', 'À moto', 'Save the Sheep', 'saveTheSheep'],
                ['gordon-attack', 'Attaque', 'Beat Match to Pass', 'beatMatchToPass'],
            ],
            'name' => 'Gordon',
            'role' => 'le héros de mes jeux',
        ],
        ['sheep-walk', 'Le mouton', 'Save the Sheep', 'saveTheSheep'],
    ],
    'Ennemis' => [
        ['trex-walk', 'Le T-Rex', 'Save the Sheep', 'saveTheSheep'],
        ['canonrex-shoot', 'Le CanonRex', 'Save the Sheep', 'saveTheSheep'],
        ['spider-walk', "L'araignée", 'Beat Match to Pass', 'beatMatchToPass'],
        ['ant-walk', 'La fourmi', 'Beat Match to Pass', 'beatMatchToPass'],
        ['beetle-walk', 'Le scarabée', 'Beat Match to Pass', 'beatMatchToPass'],
    ],
];

$toolList = [
    'Langages' => 'PHP, Dart, GDScript, JavaScript, Python',
    'Outils' => 'Godot, Flutter, Visual Studio Code',
    'Système' => 'LMDE, GLF OS',
];

$plural = function (int $count, string $singular, string $pluralForm) {
    return $count . ' ' . ($count > 1 ? $pluralForm : $singular);
};
?>
<header class="about-intro">
    <img class="about-avatar" src="images/pixel/avatar-pixel.png" alt="Portrait de Michael Bertocchi en pixel art" width="120" height="120">
    <div>
        <h1>Michael Bertocchi, alias Mika</h1>
        <p class="about-lead">
            Je code sur mon temps perso depuis <?php echo $this->paramList['startYear'] ?>.
            En <?php echo $this->paramList['yearCount'] ?> ans, ça donne
            <a href="<?php echo $this->paramList['gamePage'] ?>"><?php echo $plural($this->paramList['gameCount'], 'jeu', 'jeux') ?></a>,
            <a href="<?php echo $this->paramList['appPage'] ?>"><?php echo $plural($this->paramList['appCount'], 'logiciel', 'logiciels') ?></a> pour Linux
            et <a href="<?php echo $this->paramList['articlePage'] ?>"><?php echo $plural($this->paramList['articleCount'], 'article', 'articles') ?></a> dans la presse Linux.
            Le code de tout ça est sur <a href="https://github.com/imikado" target="_blank">GitHub</a>.
        </p>
        <p class="about-elsewhere">
            <a href="https://github.com/imikado" target="_blank">github.com/imikado</a>
            <a href="https://dupot-org.itch.io/" target="_blank">dupot-org.itch.io</a>
        </p>
    </div>
</header>

<section class="about-row">
    <h2>Parcours</h2>
    <div class="about-prose">
        <p>J'ai appris le PHP tout seul au début des années 2000, d'abord pour mon premier site perso, un petit journal en ligne (L'info est à vous), puis pour d'autres projets&nbsp;: un roman participatif («&nbsp;Au fil des mots&nbsp;»), un site de prévention…</p>
        <p>Ensuite sont venus JavaScript, puis Flash et ActionScript, d'abord avec Macromedia Flash, puis sous GNU/Linux avec MTASC et Haxe pour générer mes swf. De projet en projet, ma passion est devenue mon métier.</p>
    </div>
</section>

<section class="about-row">
    <h2>Aujourd'hui</h2>
    <div class="about-prose">
        <p>Sur mon temps perso, je fais des jeux et des applications pour Linux, j'écris pour Linux Pratique et GNU/Linux Magazine, et je maintiens mes frameworks PHP et mon site de prévention.</p>
        <p>Je fais aussi partie de l'équipe de <a href="https://glfos.org/">GLF OS</a>, une distribution GNU/Linux française basée sur NixOS, et je suis membre actif des communautés Gaming Linux FR et TechCafé.</p>
        <p>Avant ça, j'ai animé les podcasts nipSource, sur le logiciel libre, et une pincée de sel, sur la cuisine, dans la galaxie nipCast (merci à <a href="https://twitter.com/bcurdy" target="_blank">Ben Curdy</a> de nous avoir fait confiance).</p>
    </div>
</section>

<section class="about-row">
    <h2>Avec quoi</h2>
    <dl class="about-tools">
        <?php foreach ($toolList as $labelLoop => $valueLoop) : ?>
            <div>
                <dt><?php echo $labelLoop ?></dt>
                <dd><?php echo $valueLoop ?></dd>
            </div>
        <?php endforeach; ?>
    </dl>
</section>

<section class="about-row">
    <h2>Les personnages de mes jeux</h2>
    <div class="about-cast-groups">
        <?php foreach ($castGroupList as $groupLoop => $castList) : ?>
            <div class="about-cast-group">
                <h3><?php echo $groupLoop ?></h3>
                <ul class="about-cast">
                    <?php foreach ($castList as $castLoop) : ?>
                        <?php if (isset($castLoop['poses'])) : ?>
                            <li class="about-cast-multi">
                                <div class="about-cast-poses">
                                    <?php foreach ($castLoop['poses'] as $poseLoop) : ?>
                                        <a href="<?php echo ProjectDetailPage::getFilenameById($poseLoop[3]) ?>">
                                            <span class="about-cast-stage"><?php echo $sprite($poseLoop[0], 2) ?></span>
                                            <em><?php echo $poseLoop[1] ?></em>
                                            <span><?php echo $poseLoop[2] ?></span>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                                <p class="about-cast-name"><strong><?php echo $castLoop['name'] ?></strong>, <?php echo $castLoop['role'] ?></p>
                            </li>
                        <?php else : ?>
                            <li>
                                <a href="<?php echo ProjectDetailPage::getFilenameById($castLoop[3]) ?>">
                                    <span class="about-cast-stage"><?php echo $sprite($castLoop[0], 2) ?></span>
                                    <strong><?php echo $castLoop[1] ?></strong>
                                    <span><?php echo $castLoop[2] ?></span>
                                </a>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    </div>
</section>
