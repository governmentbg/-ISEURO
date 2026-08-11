<?php
/**
 * @var \League\Plates\Template\Template $this
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var ?string $title
 * @var ?string $description
 * @var \vakata\collection\Collection<int,\euro\modules\questions\data\QuestionEntity> $questions
 * @var string $identifier
 * @var callable $fileUrl
 */
?>
<div class="container">
    <div class="page-section">
        <?php if (isset($title)) : ?>
            <h2 class="page-section__title"><?= $this->e($title); ?></h2>
        <?php endif; ?>
        <?php if (isset($description)) : ?>
            <p><?= $this->e($description); ?></p>
        <?php endif; ?>
        <div class="accord accordion accordion-flush" id="accordion-<?= $this->e($identifier); ?>">
            <?php foreach ($questions as $item) : ?>
                <div class="accord__item">
                    <h2 class="accordion-header" id="flush-heading-<?= $this->e($identifier . '-' . $item->id); ?>">
                        <button class="accord__btn btn collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#flush-collapse-<?= $this->e($identifier . '-' . $item->id); ?>"
                            aria-expanded="false"
                            aria-controls="flush-collapse-<?= $this->e($identifier . '-' . $item->id); ?>">
                            <?= $this->e($item->question); ?>
                        </button>
                    </h2>
                    <div id="flush-collapse-<?= $this->e($identifier . '-' . $item->id); ?>"
                        class="accord__content accordion-collapse collapse"
                        aria-labelledby="flush-heading-<?= $this->e($identifier . '-' . $item->id); ?>"
                        data-bs-parent="#accordion-<?= $this->e($identifier); ?>">
                        <div class="accordion-body">
                            <div class="row g-3">
                                <?php if ($item->getImage() || $item->video_url) : ?>
                                    <div class="col-md-6">
                                        <div class="accordion__media">
                                            <?php if ($item->video_url) : ?>
                                                <video class="video-js w-100" muted controls="false" loop autoplay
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
                                            <?php if ($item->getImage()) : ?>
                                                <img
                                                    src="<?php
                                                                echo $this->e(
                                                                    $url(
                                                                        $fileUrl($item->getImage()),
                                                                        [ 'w' => 600, 'h' => 400 ]
                                                                    )
                                                                );
                                                            ?>"
                                                    alt="<?= $this->e($item->question); ?>"
                                                    class="mt-3" />
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <div
                                    class="<?= $item->getImage() || $item->video_url ? 'col-md-6' : 'col-md-12'; ?>">
                                    <?= $item->answer; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>