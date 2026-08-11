<?php

/**
 * @var \League\Plates\Template\Template $this
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var string $share
 */
?>
<div class="article-tools">
    <div class="share-toggle__container">
        <button id="shareToggleBtn" class="btn u-btn-share" aria-label="<?= $this->e($intl('share.toggle')); ?>"
            aria-controls="#shareToggle" aria-expanded="true"></button>
        <div id="shareToggle" class="share-toggle">
            <h3 class="share-toggle__title"><?= $this->e($intl('share.title')); ?></h3>
            <ul>
                <li>
                    <a class="btn share-toggle__btn share-toggle__btn--fb" target="_blank"
                        href="https://www.facebook.com/sharer/sharer.php?u=<?= $this->e($url($share, [], true)); ?>">
                        Facebook
                    </a>
                </li>
                <li>
                    <a class="btn share-toggle__btn share-toggle__btn--tw" target="_blank"
                        href="https://twitter.com/intent/tweet?url=<?= $this->e($url($share, [], true)); ?>">
                        Twitter
                    </a>
                </li>
                <li>
                    <a class="btn share-toggle__btn share-toggle__btn--ln" target="_blank"
                   href="https://www.linkedin.com/shareArticle?mini=true&url=<?= $this->e($url($share, [], true)); ?>">
                        LinkedIn
                    </a>
                </li>
                <li>
                    <button class="btn share-toggle__btn share-toggle__btn--share">
                        <?= $this->e($intl('share.copy')); ?>
                    </button>
                </li>
            </ul>
        </div>
    </div>
    <button class="btn u-btn-print" aria-label="изпринтирай страницата"></button>
</div>