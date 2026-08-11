<?php
/**
 * @var \League\Plates\Template\Template $this
 * @var \vakata\collection\Collection<int,\euro\modules\galleries\data\GalleryEntity> $galleries
 * @var ?string $link
 * @var ?\euro\modules\galleries\data\GalleryEntity $top
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var callable $fileUrl
 */
?>
<?php if (isset($top)) : ?>
    <div class="col-lg-8">
        <a href="<?= $this->e($url(($link ?? 'galleries') . '/' . $top->getUrl())); ?>" class="news news--feature">
            <?php $image = $top->getImage(); ?>
            <div class="news__thumb">
                <?php if ($image) : ?>
                    <img src="<?= $this->e($url($fileUrl($image), [ 'w' => 900, 'h' => 400 ])); ?>"
                        alt="<?= $this->e($top->title); ?>" />
                <?php endif; ?>
            </div>
            <div class="news__content">
                <h2 class="news__title"><?= $this->e($top->title); ?></h2>
                <small class="news__meta"><?= $this->e($intl->date('short', $top->getFordate())); ?></small>
                <p class="news__excerpt"><?= $this->e($top->getDescription()); ?></p>
            </div>
        </a>
    </div>
<?php endif; ?>
<?php if (count($galleries)) : ?>
    <div class="<?= isset($top) ? 'col-lg-4' : 'col-lg-12'; ?>">
        <div class="row g-3">
            <?php foreach ($galleries as $item) : ?>
                <div class="<?= isset($top) ? 'col-md-6 col-lg-12' : 'col-md-6 col-lg-4'; ?>">
                    <a href="<?= $this->e($url(($link ?? 'galleries') . '/' . $item->getUrl())); ?>" class="news">
                        <?php $image = $item->getImage(); ?>
                        <div class="news__thumb">
                            <?php if ($image) : ?>
                                <img src="<?= $this->e($url($fileUrl($image), [ 'w' => 900, 'h' => 400 ])); ?>"
                                    alt="<?= $this->e($item->title); ?>" />
                            <?php endif; ?>
                        </div>
                        <div class="news__content">
                            <h2 class="news__title"><?= $this->e($item->title); ?></h2>
                            <small class="news__meta">
                                <?= $this->e($intl->date('short', $item->getFordate())); ?>
                            </small>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>
<?php if (isset($link)) : ?>
    <div class="col-12 mt-5">
        <div class="home-section__header">
            <h2 class="section-title-2">
                <span aria-hidden="true">#</span><?= $this->e($intl('galleries.all')); ?>
            </h2>
            <a href="<?= $this->e($url($link)); ?>" class="home-section__more">
                <?= $this->e($intl('galleries.all')); ?>
            </a>
        </div>
    </div>
<?php endif; ?>