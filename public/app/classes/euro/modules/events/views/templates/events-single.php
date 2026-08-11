<?php
use vakata\collection\Collection;
/**
 * @var \League\Plates\Template\Template $this
 * @var \webpublic\components\Page $page
 * @var \euro\modules\events\data\EventEntity $event
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var Collection<int,\euro\modules\events\data\EventEntity> $related
 * @var callable $formatByteSize
 * @var callable $fileUrl
 */
?>
<?php
$this->layout(
    'euro::html',
    [
        'lang'      => $page->language()->code(),
        'title'     => $event->title,
        'current'   => $page->url() . $event->getUrl(),
        'meta'      => $page->settings()
    ]
);
?>
<?php $this->start('head'); ?>
    <link rel="stylesheet" href="<?= $this->e($url('assets/leaflet/leaflet.css')); ?>" />
    <script src="<?= $this->e($url('assets/leaflet/leaflet.js')); ?>"></script>
<?php $this->stop(); ?>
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
                <div class="col-md-6 col-lg-5">
                    <div class="article-header">
                        <?php $this->insert(
                            'euro::_breadcrumb',
                            [ 'breadcrumb' => $page->breadcrumb(), 'page' => $page, 'title' => $event->title ]
                        ); ?>
                        <div class="row mb-5">
                            <?php if ($event->getStartDate()) : ?>
                                <div class="col-md-6">
                                    <h3 class="u-label-data">
                                        <span class="u-label"><?= $this->e($intl('events.start')); ?></span>
                                        <span><?= $this->e($intl->date('short', $event->getStartDate())); ?></span>
                                        <span><?= $this->e($intl->date('time', $event->getStartDate())); ?></span>
                                    </h3>
                                </div>
                            <?php endif; ?>
                            <?php if ($event->getEndDate()) : ?>
                                <div class="col-md-6">
                                    <h3 class="u-label-data">
                                        <span class="u-label"><?= $this->e($intl('events.end')); ?></span>
                                        <span><?= $this->e($intl->date('short', $event->getEndDate())); ?></span>
                                        <span><?= $this->e($intl->date('time', $event->getEndDate())); ?></span>
                                    </h3>
                                </div>
                            <?php endif; ?>
                            <?php if (strlen(trim($event->link))) : ?>
                                <div class="col-12 my-3">
                                    <a href="<?= $this->e($event->link); ?>" class="btn u-btn u-btn--yellow"
                                        target="_blank" rel="noreferrer">
                                        <?= $this->e($intl('events.register')); ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php $this->insert('euro::_share', [ 'share' => $page->url() . '/' . $event->getUrl() ]); ?>
                    </div>
                </div>
                <div class="col-md-6 col-lg-7">
                    <?php $images = $event->getImages(); ?>
                    <?php if (count($images) || strlen($event->video_url)) : ?>
                        <div class="article-media">
                            <div class="article-media__content tab-content" id="pills-tabContent" aria-hidden="true">
                                <?php if (count($images)) : ?>
                                    <div class="tab-pane fade show active" id="pills-gallery" role="tabpanel"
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
                                                                                [ 'w' => 750, 'h' => 400 ]
                                                                            )
                                                                        );
                                                                    ?>"
                                                            class="d-block w-100"
                                                            alt="<?= $this->e($event->title); ?>" />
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
                                <?php if ($event->video_url) : ?>
                                    <div class="tab-pane fade" id="pills-video" role="tabpanel"
                                        aria-labelledby="pills-video-tab" tabindex="2">
                                        <video class="video-js w-100" muted controls="false" loop autoplay
                                            preload="auto" data-setup='{
                                                "techOrder": ["youtube"],
                                                "sources": [
                                                    {
                                                        "type": "video/youtube",
                                                        "src": "<?= $this->e($event->video_url); ?>"
                                                    }
                                                ]
                                            }'>
                                        </video>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <ul class="article-media__nav tabs nav mb-3" id="pills-tab" role="tablist">
                                <?php if (count($images)) : ?>
                                    <li class="tabs__item" role="presentation">
                                        <button class="btn tabs__btn active" id="pills-gallery-tab"
                                        data-bs-toggle="pill" data-bs-target="#pills-gallery" type="button" role="tab"
                                        aria-controls="pills-gallery" aria-selected="false">
                                            <?= $this->e($intl('events.carousel.gallery')); ?>
                                        </button>
                                    </li>
                                <?php endif; ?>
                                <?php if ($event->video_url) : ?>
                                    <li class="tabs__item" role="presentation">
                                        <button class="btn tabs__btn" id="pills-video-tab" data-bs-toggle="pill"
                                        data-bs-target="#pills-video" type="button" role="tab"
                                        aria-controls="pills-video" aria-selected="false">
                                            <?= $this->e($intl('events.carousel.video')); ?>
                                        </button>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    <div class="article-content"><?= $event->content; ?></div>
                    <?php $documents = $event->getDocuments(); ?>
                    <?php if (count($documents)) : ?>
                        <div class="article-section">
                            <h2 class="article-section__title"><?= $this->e($intl('events.documents')); ?></h2>
                            <ul class="download-link__list">
                                <?php foreach ($documents as $doc) : ?>
                                    <li>
                                        <a class="download-link" target="_blank"
                                            href="<?= $this->e($url($fileUrl($doc))); ?>">
                                            <h3 class="download-link__title">
                                                <?= $this->e($doc->setting('name') ?? $doc->name()); ?>
                                                <span class="dwonload-link__meta"
                                                    aria-label="<?= $this->e($intl('events.documents.type')); ?>">
                                                    <?= $this->e($doc->ext()); ?>
                                                </span>
                                                <span class="dwonload-link__meta"
                                                    aria-label="<?= $this->e($intl('events.documents.type')); ?>">
                                                    <?= $this->e($formatByteSize($doc->size())); ?>
                                                </span>
                                            </h3>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    <div class="article-section">
                        <h2 class="article-section__title"><?= $this->e($intl('events.info')); ?></h2>
                        <div class="row">
                            <?php if (strlen(trim($event->organizer))) : ?>
                                <div class="col-md-6 col-lg-4 mb-3">
                                    <small class="u-label"><?= $this->e($intl('events.organizer')); ?></small>
                                    <h3 class="u-label-data"><?= $this->e($event->organizer); ?></h3>
                                </div>
                            <?php endif; ?>
                            <?php if (strlen(trim($event->phone))) : ?>
                                <div class="col-md-6 col-lg-4 mb-3">
                                    <small class="u-label"><?= $this->e($intl('events.phone')); ?></small>
                                    <h3 class="u-label-data">
                                        <a href="tel:<?= $this->e(trim($event->phone)); ?>">
                                            <?= $this->e($event->phone); ?>
                                        </a>
                                    </h3>
                                </div>
                            <?php endif; ?>
                            <?php if (strlen(trim($event->email))) : ?>
                                <div class="col-md-6 col-lg-4 mb-3">
                                    <small class="u-label"><?= $this->e($intl('events.mail')); ?></small>
                                    <h3 class="u-label-data">
                                        <a href="mailto:<?= $this->e(trim($event->mail)); ?>">
                                            <?= $this->e($event->email); ?>
                                        </a>
                                    </h3>
                                </div>
                            <?php endif; ?>
                            <div class="col-12 mb-3">
                                <?php if (strlen(trim($event->address))) : ?>
                                    <small class="u-label"><?= $this->e($intl('events.place')); ?></small>
                                    <h3 class="u-label-data"><?= $this->e($event->address); ?></h3>
                                <?php endif; ?>
                                <?php if (strlen(trim($event->coordinates ?? ''))) : ?>
                                    <div id="map" class="map" data-coordinates='<?= $event->coordinates; ?>'></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>
<?php $this->insert('euro::_footer', [ 'page' => $page ]); ?>