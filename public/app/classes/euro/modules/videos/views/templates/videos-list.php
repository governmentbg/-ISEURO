<?php
/**
 * @var \League\Plates\Template\Template $this
 * @var \webpublic\components\Page $page
 * @var \vakata\collection\Collection<int,\euro\modules\videos\data\VideoEntity> $videos
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var array{current:int,perPage:int,min:int,max:int} $pagination
 * @var callable $fileUrl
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
        <?php foreach ($widgets['before-main'] ?? [] as $widget) : ?>
            <?= $widget->render() ?>
        <?php endforeach ?>
        <?php if (count($videos)) : ?>
            <section class="page-section">
                <h2 class="page-section__title"><?= $this->e($intl('videos.more')); ?></h2>
                <div class="row">
                    <?php foreach ($videos as $item) : ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <a href="<?= $this->e($url($page->url() . '/' . $item->getUrl())); ?>"
                                class="news video-thumb">
                                <div class="news__thumb">
                                    <?php if ($item->video_url) : ?>
                                        <?php $img = $item->getThumbnail(); ?>
                                        <?php if ($img) : ?>
                                            <img src="<?= $this->e($img); ?>" alt="<?= $this->e($item->title); ?>" />
                                        <?php endif; ?>
                                    <?php elseif ($item->getPoster()) : ?>
                                        <img src="<?= $this->e($url($fileUrl($item->getPoster()))); ?>"
                                            alt="<?= $this->e($item->title); ?>" />
                                    <?php endif; ?>
                                </div>
                                <div class="news__content">
                                    <h3 class="news__title"><?= $this->e($item->title); ?></h3>
                                    <small class="news__meta">
                                        <?= $this->e($intl->date('short', $item->getFordate())); ?>
                                    </small>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?= $this->insert('euro::_pagination', [ 'pagination' => $pagination, 'page' => $page ]); ?>
            </div>
        <?php endif; ?>
        <?php foreach ($widgets['after-main'] ?? [] as $widget) : ?>
            <?= $widget->render() ?>
        <?php endforeach ?>
    </div>
</main>
<?php $this->insert('euro::_footer', [ 'page' => $page ]); ?>