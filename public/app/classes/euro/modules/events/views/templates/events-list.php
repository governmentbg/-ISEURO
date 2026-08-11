<?php
/**
 * @var \League\Plates\Template\Template $this
 * @var \webpublic\components\Page $page
 * @var \vakata\collection\Collection<int,\euro\modules\events\data\EventEntity> $upcoming
 * @var \vakata\collection\Collection<int,\euro\modules\events\data\EventEntity> $past
 * @var array{current:int,perPage:int,min:int,max:int} $pagination
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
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
        <?php if (count($upcoming)) : ?>
            <section class="page-section">
                <h2 class="page-section__title"><?= $this->e($intl('events.upcoming')); ?></h2>
                <div class="row">
                    <?php foreach ($upcoming as $item) : ?>
                        <div class="col-md-6 col-lg-4">
                            <a href="<?= $this->e($url($page->url() . '/' . $item->getUrl())); ?>" class="event">
                                <div class="event__date" aria-hidden="true">
                                    <?= $this->e(date('d.m', $item->getStartDate())); ?>
                                    <span><?= $this->e(date('Y', $item->getStartDate())); ?></span>
                                </div>
                                <h3 class="event__title">
                                    <span class="visually-hidden">
                                        <?= $this->e(date('d.m.Y', $item->getStartDate())); ?>
                                    </span>
                                    <?= $this->e($item->title); ?>
                                    <?php $place = $item->getPlace(); ?>
                                    <span class="visually-hidden">
                                        <?= $this->e($place); ?>
                                    </span>
                                </h3>
                                <small class="event__meta" aria-hidden="true"><?= $this->e($place); ?></small>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
        <?php if (count($past)) : ?>
            <section class="page-section">
                <h2 class="page-section__title"><?= $this->e($intl('events.past')); ?></h2>
                <div class="row">
                    <?php foreach ($past as $item) : ?>
                        <div class="col-md-6 col-lg-4">
                            <a href="<?= $this->e($url($page->url() . '/' . $item->getUrl())); ?>"
                                class="event event--passed">
                                <div class="event__date" aria-hidden="true">
                                    <?= $this->e(date('d.m', $item->getStartDate())); ?>
                                    <span><?= $this->e(date('Y', $item->getStartDate())); ?></span>
                                </div>
                                <h3 class="event__title">
                                    <span class="visually-hidden">
                                        <?= $this->e(date('d.m.Y', $item->getStartDate())); ?>
                                    </span>
                                    <?= $this->e($item->title); ?>
                                    <?php $place = $item->getPlace(); ?>
                                    <span class="visually-hidden">
                                        <?= $this->e($place); ?>
                                    </span>
                                </h3>
                                <small class="event__meta" aria-hidden="true"><?= $this->e($place); ?></small>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
            <?= $this->insert('euro::_pagination', [ 'pagination' => $pagination, 'page' => $page ]); ?>
        <?php endif; ?>
    </div>
</main>
<?php $this->insert('euro::_footer', [ 'page' => $page ]); ?>