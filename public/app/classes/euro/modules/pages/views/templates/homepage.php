<?php
/**
 * @var \League\Plates\Template\Template $this
 * @var \webpublic\components\Page $page
 * @var string $content
 * @var array<string,array<\euro\modules\AbstractWidget>> $widgets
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
                <?php if ($page->language()->lang() === 1) : ?>
                    <img src="<?= $this->e($url('assets/images/jpg/image-banner-' . ($page->language()->code()) . '.jpg')); ?>"
                        alt="EU">
                <?php else : ?>
                    <a href="<?= $this->e($url('en/forum')); ?>">
                        <img src="<?= $this->e($url('assets/images/png/forum_baner.png')); ?>" alt="EU">
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php foreach ($widgets['before-main'] ?? [] as $widget) : ?>
        <?= $widget->render() ?>
    <?php endforeach; ?>
    <?php if (isset($widgets['news-tabs']) && count($widgets['news-tabs'])) : ?>
        <?php $this->insert(
            'euro::_tabs',
            [
                'widgets'   => $widgets['news-tabs'],
                'title'     => 'site.home.news',
                'light'     => true
            ]
        ); ?>
    <?php endif; ?>
    <?php foreach ($widgets['after-main'] ?? [] as $widget) : ?>
        <?= $widget->render() ?>
    <?php endforeach; ?>
    <?php if (isset($widgets['video-section']) && count($widgets['video-section'])) : ?>
        <?php $this->insert(
            'euro::_background',
            [
                'widgets'   => $widgets['video-section'],
                'title'     => 'site.home.video'
            ]
        ); ?>
    <?php endif; ?>
    <?php foreach ($widgets['money'] ?? [] as $widget) : ?>
        <?= $widget->render() ?>
    <?php endforeach; ?>
</main>
<?php $this->insert('euro::_footer', [ 'page' => $page ]); ?>