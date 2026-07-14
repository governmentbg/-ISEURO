<?php
/**
 * @var \League\Plates\Template\Template $this
 * @var \webpublic\components\Page $page
 * @var string $content
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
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
            <?= $content ?>
        </div>
    </div>
    <?php foreach ($widgets['after-main'] ?? [] as $widget) : ?>
        <?= $widget->render() ?>
    <?php endforeach ?>
</main>
<?php $this->insert('euro::_footer', [ 'page' => $page ]); ?>