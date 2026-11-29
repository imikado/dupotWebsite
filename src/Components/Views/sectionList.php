<?php

use MyWebsite\Apis\IconApi;
?>
<div class="about-links-group">
    <h3><?php echo $this->paramList['title'] ?></h3>
    <ul>
        <?php foreach ($this->paramList['contentList'] as $content) : ?>
            <li>
                <a href="<?php echo $content['link'] ?>" target="_blank">
                    <img src="<?php echo $content['image'] ?>" alt="" width="32" height="32">
                    <span class="about-links-text">
                        <strong><?php echo $content['title'] ?></strong>
                        <span><?php echo $content['body'] ?></span>
                        <span class="about-links-url"><?php echo $content['link_label'] ?> <?php echo IconApi::render('link-external') ?></span>
                    </span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
