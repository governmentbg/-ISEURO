<?php
use vakata\collection\Collection;
/**
 * @var \League\Plates\Template\Template $this
 * @var \webpublic\components\Page $page
 * @var \euro\modules\news\data\NewsEntity $news
 * @var \vakata\intl\Intl $intl
 * @var Collection<int,\euro\modules\news\data\NewsEntity> $related
 * @var \vakata\http\Uri $url
 * @var callable $formatByteSize
 * @var callable $fileUrl
 */
?>
<?php $main = $news->getImage(); ?>
<?php
$this->layout(
    'euro::html',
    [
        'lang'      => $page->language()->code(),
        'title'     => $news->title,
        'current'   => $page->url() . '/' . $news->getUrl(),
        'meta'      => $main ?
            array_merge($page->settings(), [ 'image' => $fileUrl($main) ]) :
            $page->settings()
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
        <section class="article a11ty-content">
            <div class="row">
                <div class="col-12">
                    <div class="article-header">
                        <?php $this->insert(
                            'euro::_breadcrumb',
                            [ 'breadcrumb' => $page->breadcrumb(), 'page' => $page, 'title' => $news->title ]
                        ); ?>
                    </div>
                </div>
                <div class="col-md-8">
                    <?php $images = $news->getImages(); ?>
                    <?php if ($main || count($images)) : ?>
                        <div class="article-media">
                            <div class="article-media__content tab-content" id="pills-tabContent" aria-hidden="true">
                                <?php if ($main) : ?>
                                    <div class="tab-pane fade show active" id="pills-image" role="tabpanel"
                                        aria-labelledby="pills-image-tab" tabindex="0">
                                        <img src="<?= $this->e($url($fileUrl($main), [ 'w' => 900 ])); ?>"
                                            alt="<?= $this->e($news->title); ?>" />
                                    </div>
                                <?php endif; ?>
                                <?php if (count($images)) : ?>
                                    <div class="tab-pane fade" id="pills-gallery" role="tabpanel"
                                        aria-labelledby="pills-gallery-tab" tabindex="1">
                                        <div id="articleGalleryCarousel" class="carousel slide" data-bs-ride="carousel">
                                            <div class="carousel-inner">
                                                <?php foreach ($images as $key => $image) : ?>
                                                    <div class="carousel-item<?= $key === 0 ? ' active' : ''; ?>">
                                                        <img
                                                            src="<?php
                                                                    echo $this->e(
                                                                        $url(
                                                                            $fileUrl($image),
                                                                            [ 'w' => 750 ]
                                                                        )
                                                                    );
                                                                    ?>"
                                                            class="d-block w-100"
                                                            alt="<?= $this->e($news->title); ?>" />
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                            <button class="carousel-control-prev" type="button"
                                                data-bs-target="#articleGalleryCarousel" data-bs-slide="prev">
                                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                <span class="visually-hidden">
                                                    <?= $this->e($intl('news.carousel.prev')); ?>
                                                </span>
                                            </button>
                                            <button class="carousel-control-next" type="button"
                                                data-bs-target="#articleGalleryCarousel" data-bs-slide="next">
                                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                <span class="visually-hidden">
                                                    <?= $this->e($intl('news.carousel.next')); ?>
                                                </span>
                                            </button>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <ul class="article-media__nav tabs nav mb-3" id="pills-tab" role="tablist">
                                <?php if ($main) : ?>
                                    <li class="tabs__item" role="presentation">
                                        <button class="btn tabs__btn active" id="pills-image-tab"
                                            data-bs-toggle="pill" data-bs-target="#pills-image" type="button" role="tab"
                                            aria-controls="pills-image" aria-selected="true">
                                            <?= $this->e($intl('news.carousel.image')); ?>
                                        </button>
                                    </li>
                                <?php endif; ?>
                                <?php if (count($images)) : ?>
                                    <li class="tabs__item" role="presentation">
                                        <button class="btn tabs__btn" id="pills-gallery-tab" data-bs-toggle="pill"
                                        data-bs-target="#pills-gallery" type="button" role="tab"
                                        aria-controls="pills-gallery" aria-selected="false">
                                            <?= $this->e($intl('news.carousel.gallery')); ?>
                                        </button>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    <div class="article-header__subcontainer row">
                        <div class="col">
                            <div class="article__meta">
                                <small aria-hidden="true"><?= $this->e($intl('news.published')); ?></small>
                                <p aria-label="<?= $this->e($intl('news.published')); ?>">
                                    <?= $this->e($intl->date('short', $news->getFordate())); ?>
                                </p>
                            </div>
                        </div>
                        <div class="col-auto">
                            <?php $this->insert('euro::_share', [ 'share' => $page->url() . '/' . $news->getUrl() ]); ?>
                        </div>
                    </div>
                    <div class="article-content"><?= $news->content; ?></div>
                    <?php $documents = $news->getDocuments(); ?>
                    <?php if (count($documents)) : ?>
                        <div class="article-section">
                            <h2 class="article-section__title"><?= $this->e($intl('news.documents')); ?></h2>
                            <ul class="download-link__list">
                                <?php foreach ($documents as $doc) : ?>
                                    <li>
                                        <a class="download-link" target="_blank"
                                            href="<?= $this->e($url($fileUrl($doc))); ?>">
                                            <h3 class="download-link__title">
                                                <?= $this->e($doc->setting('name') ?? $doc->name()); ?>
                                                <span class="dwonload-link__meta"
                                                    aria-label="<?= $this->e($intl('news.documents.type')); ?>">
                                                    <?= $this->e($doc->ext()); ?>
                                                </span>
                                                <span class="dwonload-link__meta"
                                                    aria-label="<?= $this->e($intl('news.documents.type')); ?>">
                                                    <?= $this->e($formatByteSize($doc->size())); ?>
                                                </span>
                                            </h3>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>
                <?php if (count($related)) : ?>
                    <aside class="col-md-4">
                        <h2 class="page-section__title"><?= $this->e($intl('news.related')); ?></h2>
                        <?php foreach ($related as $item) : ?>
                            <a href="<?= $this->e($url($page->url() . '/' . $item->getUrl())); ?>" class="news">
                                <div class="news__content">
                                    <h3 class="news__title"><?= $this->e($item->title); ?></h3>
                                    <small class="news__meta">
                                        <?= $this->e($intl->date('short', $item->getFordate())); ?>
                                    </small>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </aside>
                <?php endif; ?>
            </div>
        </section>
    </div>
    <div class="container">
        <div class="row">
            <?php foreach ($widgets['after-main'] ?? [] as $widget) : ?>
                <?= $widget->render() ?>
            <?php endforeach ?>
        </div>
    </div>
</main>
<?php $this->insert('euro::_footer', [ 'page' => $page ]); ?>