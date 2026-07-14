<?php
/**
 * @var \League\Plates\Template\Template $this
 * @var \vakata\collection\Collection<int,\euro\modules\videos\data\VideoEntity> $videos
 * @var ?string $link
 * @var ?\euro\modules\videos\data\VideoEntity $top
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var callable $fileUrl
 */
?>
<?php if (isset($top)) : ?>
    <div class="col-lg-8">
        <div class="news news--feature">
            <div class="news__thumb">
                <?php if ($top->getVideoFile()) : ?>
                    <video class="video-js w-100" controls preload="auto" data-setup="{}"
                        poster="<?php
                                    echo $this->e(
                                        $top->getPoster() ?
                                            $url($fileUrl($top->getPoster())) :
                                            ''
                                        );
                                    ?>">
                        <source src="<?= $this->e($url($fileUrl($top->getVideoFile()))); ?>"
                            type="video/mp4" />
                    </video>
                <?php else : ?>
                    <video class="video-js w-100" controls="false" loop
                        preload="auto" data-setup='{
                            "techOrder": ["youtube"],
                            "sources": [
                                {
                                    "type": "video/youtube",
                                    "src": "<?= $this->e($top->video_url); ?>"
                                }
                            ]
                        }'>
                    </video>
                <?php endif; ?>
            </div>
            <div class="news__content">
                <a href="<?= $this->e($url(($link ?? 'videos') . '/' . $top->getUrl())); ?>">
                    <h2 class="news__title"><?= $this->e($top->title); ?></h2>
                </a>
                <small class="news__meta"><?= $this->e($intl->date('short', $top->getFordate())); ?></small>
                <p class="news__excerpt"><?= $this->e($top->getDescription()); ?></p>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php if (count($videos)) : ?>
    <div class="col-lg-4">
        <div class="row g-3">
            <?php foreach ($videos as $item) : ?>
                <div class="col-12">
                    <div class="news news--feature">
                        <div class="news__thumb">
                            <?php if ($item->getVideoFile()) : ?>
                                <video class="video-js w-100" controls preload="auto" data-setup="{}"
                                    poster="<?php
                                                echo $this->e(
                                                    $item->getPoster() ?
                                                        $url($fileUrl($item->getPoster())) :
                                                        ''
                                                    );
                                                ?>">
                                    <source src="<?= $this->e($url($fileUrl($item->getVideoFile()))); ?>"
                                        type="video/mp4" />
                                </video>
                            <?php else : ?>
                                <video class="video-js w-100" controls="false" loop
                                    preload="auto" data-setup='{
                                        "techOrder": ["youtube"],
                                        "sources": [
                                            {
                                                "type": "video/youtube",
                                                "src": "<?= $this->e($item->video_url); ?>"
                                            }
                                        ]
                                    }'>
                                </video>
                            <?php endif; ?>
                        </div>
                        <div class="news__content">
                            <a href="<?= $this->e($url(($link ?? 'videos') . '/' . $item->getUrl())); ?>">
                                <h2 class="news__title"><?= $this->e($item->title); ?></h2>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>
<?php if (isset($link)) : ?>
    <div class="col-12 mt-5">
        <div class="home-section__header">
            <h2 class="section-title-2"><span aria-hidden="true">#</span><?= $this->e($intl('videos.all')); ?></h2>
            <a href="<?= $this->e($url($link)); ?>" class="home-section__more"><?= $this->e($intl('videos.all')); ?></a>
        </div>
    </div>
<?php endif; ?>