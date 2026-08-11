<?php
/**
 * @var \League\Plates\Template\Template $this
 * @var \webpublic\components\Page $page
 * @var \euro\modules\galleries\data\GalleryEntity $gallery
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 */
?>
<?php
$this->layout(
    'euro::html',
    [
        'lang'      => $page->language()->code(),
        'title'     => $gallery->title,
        'current'   => $page->url() . '/' . $gallery->getUrl(),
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
        <section class="article a11ty-content">
            <div class="row">
                <div class="col-md-6 col-lg-5">
                    <div class="article-header">
                        <?php $this->insert(
                            'euro::_breadcrumb',
                            [ 'breadcrumb' => $page->breadcrumb(), 'page' => $page, 'title' => $gallery->title ]
                        ); ?>
                        <div class="article__meta">
                            <small aria-hidden="true"><?= $this->e($intl('galleries.published')); ?></small>
                            <p aria-label="<?= $this->e($intl('galleries.published')); ?>">
                                <?= $this->e($intl->date('short', $gallery->getFordate())); ?>
                            </p>
                        </div>
                        <?php $this->insert('euro::_share', [ 'share' => $page->url() . '/' . $gallery->getUrl() ]); ?>
                    </div>
                </div>
                <div class="col-md-6 col-lg-7">
                    <?php $images = $gallery->getImages(); ?>
                    <?php if (count($images)) : ?>
                        <div class="gallery-item__listing">
                            <div class="row g-2 mb-4">
                                <?php foreach ($images as $image) : ?>
                                    <div class="col-6 col-lg-4">
                                        <button class="gallery-item"
                                            data-src="<?php
                                                        echo $this->e(
                                                            $url(
                                                                'upload/' . $image->id() . '/' . $image->name(),
                                                                [ 'w' => 1200, 'h' => 800 ]
                                                            )
                                                        );
                                                        ?>"
                                            data-title="<?= $this->e($image->setting('title') ?? $gallery->title); ?>"
                                            data-caption="<?= $this->e($image->setting('description') ?? ''); ?>">
                                            <img src="<?php
                                                        echo $this->e(
                                                            $url(
                                                                'upload/' . $image->id() . '/' . $image->name(),
                                                                [ 'w' => 250, 'h' => 150 ]
                                                            )
                                                        );
                                                        ?>"
                                                alt="<?= $this->e($image->setting('title') ?? $gallery->title); ?>" />
                                        </button>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    <div class="article-content"><?= $gallery->content; ?></div>
                </div>
            </div>
        </section>
    </div>
</main>
<?php $this->insert('euro::_footer', [ 'page' => $page ]); ?>
<script src="<?= $this->e($url('assets/scripts/framebox.js')); ?>"></script>