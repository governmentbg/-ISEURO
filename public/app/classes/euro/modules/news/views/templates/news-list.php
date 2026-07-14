<?php
/**
 * @var \League\Plates\Template\Template $this
 * @var \webpublic\components\Page $page
 * @var \vakata\collection\Collection<int,\euro\modules\news\data\NewsEntity> $news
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
        <section class="page-section">
            <h2 class="visually-hidden"><?= $this->e($intl('news.all')); ?></h2>
            <div class="row">
                <?php if (count($news)) : ?>
                    <?php foreach ($news as $item) : ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <a href="<?= $this->e($url($page->url() . '/' . $item->getUrl())); ?>" class="news">
                                <div class="news__thumb">
                                    <?php if ($item->getImage()) : ?>
                                        <img
                                            src="<?php
                                                        echo $this->e(
                                                            $url(
                                                                $fileUrl($item->getImage()),
                                                                [ 'w' => 420, 'h' => 220 ]
                                                            )
                                                        );
                                                    ?>"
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
                <?php endif; ?>
            </div>
            <?= $this->insert('euro::_pagination', [ 'pagination' => $pagination, 'page' => $page ]); ?>
        </section>
        <?php foreach ($widgets['after-main'] ?? [] as $widget) : ?>
            <?= $widget->render() ?>
        <?php endforeach ?>
    </div>
</main>
<?php $this->insert('euro::_footer', [ 'page' => $page ]); ?>