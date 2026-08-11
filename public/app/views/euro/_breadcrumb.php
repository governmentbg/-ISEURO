<?php
/**
 * @var \League\Plates\Template\Template $this
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var \webpublic\components\Menu $breadcrumb
 * @var \webpublic\components\Page $page
 * @var ?string $title
 */
?>
<nav aria-label="<?= $this->e($intl('breadcrumb.title')); ?>">
    <ol class="page-breadcrumbs breadcrumb">
        <?php foreach ($breadcrumb as $item) : ?>
            <li class="breadcrumb-item">
                <a class="page-breadcrumbs__link" href="<?= $this->e($url($item->url())); ?>">
                    <?= $this->e($item->text()); ?>
                </a>
            </li>
        <?php endforeach; ?>
        <li class="visually-hidden" aria-current="page"><?= $this->e($title ?? $page->title()); ?></li>
    </ol>
    <?php if (isset($title)) : ?>
        <h1 class="article__title"><?= $this->e($title); ?></h1>
    <?php endif; ?>
</nav>