<?php
/**
 * @var \League\Plates\Template\Template $this
 * @var \webpublic\components\Page $page
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var \vakata\http\Uri $url
 * @var \webpublic\components\Menu $nodes
 */
?>
<?php
$this->layout(
    'euro::html',
    [
        'lang'      => $page->language()->code(),
        'title'     => $page->title(),
        'current'   => rtrim($page->url(), '*'),
        'meta'      => $page->settings()
    ]
);
?>
<?php $this->insert('euro::_header', [ 'menu' => $page->menu(), 'page' => $page ]); ?>
<main>
    <div class="home-section image-banner-section">
        <div class="container">
            <div class="image-banner">
                <img src="<?= $this->e($url('assets/images/jpg/image-banner-' . ($page->language()->code()) . '.jpg')); ?>"
                    alt="EU">
            </div>
        </div>
    </div>
    <div class="container">
        <div class="page-header">
            <h1 class="page-header__title"><?= $this->e($page->title()); ?></h1>
            <?php $this->insert('euro::_breadcrumb', [ 'breadcrumb' => $page->breadcrumb(), 'page' => $page ]); ?>
        </div>
    </div>
    <?php foreach ($widgets['before-main'] ?? [] as $widget) : ?>
        <?= $widget->render() ?>
    <?php endforeach ?>
    <div class="container">
        <div class="page-content">
            <div class="row sitemap__table">
                <?php foreach ($nodes as $root) : ?>
                    <?php foreach ($root->children() as $item) : ?>
                        <div class="col-md-6 col-lg-3">
                            <h2 class="sitemap__title">
                                <a href="<?= $this->e($url($item->url())); ?>"><?= $this->e($item->text()); ?></a>
                            </h2>
                            <?php if ($item->hasChildren()) : ?>
                                <ul class="sitemap">
                                    <?php foreach ($item->children() as $child) : ?>
                                        <li>
                                            <a href="<?= $this->e($url($child->url())); ?>" class="sitemap__link">
                                                <?= $this->e($child->text()); ?>
                                            </a>
                                            <?php if ($child->hasChildren()) : ?>
                                                <?=
                                                    $this->insert(
                                                        'pages::templates/_sitemap',
                                                        [ 'nodes' => $child->children() ]
                                                    );
                                                ?>
                                            <?php endif; ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php foreach ($widgets['after-main'] ?? [] as $widget) : ?>
        <?= $widget->render() ?>
    <?php endforeach ?>
</main>
<?php $this->insert('euro::_footer', [ 'page' => $page ]); ?>