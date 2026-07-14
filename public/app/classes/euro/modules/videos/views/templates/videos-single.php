<?php
/**
 * @var \League\Plates\Template\Template $this
 * @var \webpublic\components\Page $page
 * @var \euro\modules\videos\data\VideoEntity $video
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var callable $fileUrl
 */
?>
<?php
$this->layout(
    'euro::html',
    [
        'lang'      => $page->language()->code(),
        'title'     => $video->title,
        'current'   => $page->url() . '/' . $video->getUrl(),
        'meta'      => $video->getVideoFile() ?
            array_merge($page->settings(), [ 'image' => $fileUrl($video->getPoster()) ]) :
            array_merge($page->settings(), [ 'image' => $video->getThumbnail() ])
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
                            [ 'breadcrumb' => $page->breadcrumb(), 'page' => $page, 'title' => $video->title ]
                        ); ?>
                        <div class="article__meta">
                            <small aria-hidden="true"><?= $this->e($intl('videos.published')); ?></small>
                            <p aria-label="<?= $this->e($intl('videos.published')); ?>">
                                <?= $this->e($intl->date('short', $video->getFordate())); ?>
                            </p>
                        </div>
                        <?php $this->insert('euro::_share', [ 'share' => $page->url() . '/' . $video->getUrl() ]); ?>
                    </div>
                </div>
                <div class="col-md-6 col-lg-7">
                    <div class="article-media">
                        <div class="article-media__content tab-content" id="pills-tabContent">
                            <div class="tab-pane fade active show" id="pills-video" role="tabpanel"
                                aria-labelledby="pills-video-tab" tabindex="0">
                                <?php if ($video->getVideoFile()) : ?>
                                    <video id="my-video" class="video-js w-100" controls preload="auto" data-setup="{}"
                                        poster="<?php
                                                        echo $this->e(
                                                            $video->getPoster() ?
                                                                $url($fileUrl($video->getPoster())) :
                                                                ''
                                                            );
                                                        ?>">
                                        <source src="<?= $this->e($url($fileUrl($video->getVideoFile()))); ?>"
                                            type="video/mp4" />
                                    </video>
                                <?php else : ?>
                                    <video id="my-video"  class="video-js w-100" controls="false" loop
                                        preload="auto" data-setup='{
                                            "techOrder": ["youtube"],
                                            "sources": [
                                                {
                                                    "type": "video/youtube",
                                                    "src": "<?= $this->e($video->video_url); ?>"
                                                }
                                            ]
                                        }'>
                                    </video>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="article-content"><?= $video->content; ?></div>
                </div>
            </div>
        </section>
    </div>
</main>
<?php $this->insert('euro::_footer', [ 'page' => $page ]); ?>