<?php

use MyWebsite\Pages\ProjectDetailPage;

$featured = $this->paramList['featured'];
$gamePage = $this->paramList['gamePage'];
$appPage = $this->paramList['appPage'];
$libPage = $this->paramList['libPage'];
$articlePage = $this->paramList['articlePage'];
$aboutPage = $this->paramList['aboutPage'];

// sprites générés par update_pixel_sprites.py : largeur, hauteur, nombre d'images, durée d'une image (ms, comme dans le jeu)
$spriteList = [
    'gordon-walk-shoot' => [31, 31, 22, 100],
    'trex-walk-hit' => [55, 36, 22, 100],
    'sheep-walk' => [27, 15, 2, 160],
];
$sprite = function (string $name, int $scale) use ($spriteList) {
    list($width, $height, $frameCount, $frameMs) = $spriteList[$name];
    return '<span class="px-sprite" style="--img: url(/images/pixel/' . $name . '.png); --w: ' . $width . '; --h: ' . $height . '; --n: ' . $frameCount . '; --s: ' . $scale . '; --ms: ' . $frameMs . 'ms"></span>';
};
?>
<section class="home-intro">
    <div class="home-intro-text">
        <p class="home-hello">
            <img src="images/pixel/avatar-pixel.png" alt="" width="40" height="40">
            <span>J'me présente, je m'appelle Michaël, alias <a href="<?php echo $aboutPage ?>">Mika</a>.</span>
        </p>
        <h1>Je fais des jeux en pixel art et des logiciels libres pour Linux.</h1>
        <p class="home-lead">
            Autodidacte, je code depuis le début des années 2000, sur mon temps perso.
            Ici, vous trouverez <a href="<?php echo $gamePage ?>">mes jeux</a>,
            <a href="<?php echo $appPage ?>">mes logiciels</a>,
            <a href="<?php echo $libPage ?>">mes librairies</a>
            et <a href="<?php echo $articlePage ?>">mes articles</a> pour GNU/Linux Magazine et Linux Pratique.
            Tout est gratuit, et le code source est sur <a href="https://github.com/imikado" target="_blank">GitHub</a>.
        </p>
    </div>

    <?php if ($featured) : ?>
        <a class="home-featured" href="<?php echo ProjectDetailPage::getFilenameById($featured->id) ?>">
            <img src="images/<?php echo $featured->thumbnail ?>" alt="Capture d'écran de <?php echo $featured->title ?>">
            <span class="home-featured-caption">
                <span class="home-featured-label">Dernier jeu</span>
                <strong><?php echo $featured->title ?></strong>
            </span>
        </a>
    <?php endif; ?>
</section>

<div class="home-scene" aria-hidden="true">
    <div class="px-chase">
        <span class="home-gordon">
            <?php echo $sprite('gordon-walk-shoot', 3) ?>
            <span class="home-bullet"></span>
        </span>
        <span class="home-trex"><?php echo $sprite('trex-walk-hit', 3) ?></span>
        <?php echo $sprite('sheep-walk', 3) ?>
    </div>
    <div class="px-ground"></div>
</div>