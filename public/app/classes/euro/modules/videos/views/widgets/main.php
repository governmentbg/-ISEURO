<?php
/**
 * @var \League\Plates\Template\Template $this
 * @var ?\euro\modules\videos\data\VideoEntity $video
 * @var callable $fileUrl
 * @var \vakata\http\Uri $url
 */
?>
<?php if (isset($video)) : ?>
    <div class="row g-5">
        <?php if ($video->video_url) : ?>
            <div class="col-md-8">
                <video class="video-js w-100" muted controls="false" loop autoplay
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
            </div>
        <?php elseif ($video->getVideoFile()) : ?>
            <video class="video-js w-100" controls preload="auto" data-setup="{}"
                poster="<?= $this->e($video->getPoster() ? $url($fileUrl($video->getPoster())) : ''); ?>">
                <source src="<?= $this->e($url($fileUrl($video->getVideoFile()))); ?>"
                    type="video/mp4" />
            </video>
        <?php endif; ?>
        <div class="<?= $video->video_url ? 'col-md-4' : 'col-md-12'; ?>">
            <h3 class="video-carousel__title"><?= $this->e($video->title); ?></h3>
            <div class="video-carousel__content"><?= $video->content; ?></div>
        </div>
    </div>
<?php endif; ?>