<?php
/**
 * @var \League\Plates\Template\Template $this
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var \webpublic\components\Menu $menu
 * @var \webpublic\components\Page $page
 * @var bool $CLI
 */
?>
<header class="header">
    <div class="container">
        <h2 class="header__title">
            <a class="brand-video" href="<?= $this->e($url($page->language()->code())); ?>">
                <video id="brandVideo" class="video-js w-100" muted controls="false" autoplay preload="auto"
                    data-setup="">
                    <source src="<?= $this->e(
                        $url('assets/images/video/euro-' . $page->language()->code() . '.mp4')
                    ); ?>" type="video/mp4" />
                </video>
            </a>
            <a href="<?= $this->e($url($page->language()->code())); ?>" class="brand">
                <p class="visually-hidden">
                    <span><?= $this->e($intl('site.title.first')); ?></span>
                    <span><?= $this->e($intl('site.title.second')); ?></span>
                    <?= $this->e($intl('site.title.third')); ?>
                </p>
            </a>
        </h2>
    </div>
    <div class="header__nav">
        <nav class="main-nav navbar navbar-expand-lg">
            <div class="container container-lg-fluid">
                <div class="main-nav__header">
                    <a class="main-nav__link main-nav__link--home" aria-current="page"
                        href="<?= $this->e($url($page->language()->code())); ?>">
                        <span class="visually-hidden"><?= $this->e($intl('site.home')); ?></span>
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#mainNavContent" aria-controls="mainNavContent"
                        aria-expanded="false" aria-label="Toggle navigation"></button>
                </div>
                <div class="main-nav__container">
                    <div class="collapse navbar-collapse" id="mainNavContent">
                        <ul class="main-nav__list navbar-nav">
                            <li class="main-nav__item">
                                <a class="main-nav__link main-nav__link--home" aria-current="page"
                                    href="<?= $this->e($url($page->language()->code())); ?>">
                                    <span class="visually-hidden"><?= $this->e($intl('site.home')); ?></span>
                                </a>
                            </li>
                            <?php foreach ($menu->getIterator() as $item) : ?>
                                <li class="main-nav__item">
                                    <?php if ($item->hasChildren()) : ?>
                                        <button class="main-nav__link subnav-toggle" aria-expanded="false">
                                            <?= $this->e($item->text()); ?>
                                        </button>
                                    <?php else : ?>
                                        <a class="main-nav__link" aria-current="page"
                                            href="<?= $this->e($url($item->url())); ?>">
                                            <?= $this->e($item->text()); ?>
                                        </a>
                                    <?php endif; ?>
                                    <ul class="subnav subnav--1">
                                        <?php foreach ($item->children() as $child) : ?>
                                            <li class="subnav__item">
                                                <?php if ($child->hasChildren()) : ?>
                                                    <button class="subnav-toggle" aria-expanded="false">
                                                        <?= $this->e($child->text()); ?>
                                                    </button>
                                                    <ul class="subnav subnav--2">
                                                        <?php foreach ($child->children() as $chld) : ?>
                                                            <li class="subnav__item">
                                                                <a href="<?= $this->e($url($chld->url())); ?>">
                                                                    <?= $this->e($chld->text()); ?>
                                                                </a>
                                                            </li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                <?php else : ?>
                                                    <a href="<?= $this->e($url($child->url())); ?>">
                                                        <?= $this->e($child->text()); ?>
                                                    </a>
                                                <?php endif; ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </li>
                            <?php endforeach; ?>
                            <?php if (!$CLI) : ?>
                                <li class="main-nav__item">
                                    <div class="main-nav__search search">
                                        <button id="searchToggle" class="search__toggle btn"
                                            aria-label="отвори /затвори търсене" aria-controls="searchForm"
                                            aria-expanded="false"></button>
                                        <form id="searchForm" class="search__form" role="search"
                                            action="<?= $this->e($url($page->language()->code() . '/search')); ?>">
                                            <input name="term" class="search__input form-control me-2" type="search"
                                                placeholder="Въведи дума или термин за търсене и натисни enter"
                                                aria-label="Search" />
                                            <button class="visually-hidden" type="submit" aria-label="търсене"></button>
                                        </form>
                                    </div>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
                <div class="main-nav__right">
                    <div class="social">
                        <a href="https://www.facebook.com/profile.php?id=61556929971925"
                            class="social__link social__link--facebook" target="_blank" rel="noreferrer">
                            <span class="visually-hidden">facebook</span>
                        </a>
                        <a href="https://www.instagram.com/zaevrotobg/" class="social__link social__link--instagram"
                            target="_blank" rel="noreferrer">
                            <span class="visually-hidden">instagram</span>
                        </a>
                        <!-- <a href="#" class="social__link social__link--twitter" target="_blank" rel="noreferrer">
                            <span class="visually-hidden">x</span></a> -->
                        <!-- <a href="#" class="social__link social__link--linkedin" target="_blank" rel="noreferrer">
                            <span class="visually-hidden">linkedin</span></a>
                        <a href="#" class="social__link social__link--tiktok" target="_blank" rel="noreferrer">
                            <span class="visually-hidden">tiktok</span></a> -->
                    </div>
                    <?php
                    /**
                     * @var ?\webpublic\components\MenuItem $translation
                     */
                    ?>
                    <?php
                        $translation = $page->translations()
                            ->getIterator()[$page->language()->lang() === 1 ? 1 : 0] ?? null;
                    ?>
                    <?php if ($translation) : ?>
                        <a href="<?= $this->e($url($translation->url())); ?>"
                            class="main-nav__link main-nav__link--lang">
                            <span>
                                <?= $this->e($intl('site.' . ($page->language()->lang() === 1 ? 'en' : 'bg'))); ?>
                            </span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </div>
</header>
