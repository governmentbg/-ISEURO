<?php
/**
 * @var \League\Plates\Template\Template $this
 * @var ?string $title
 * @var array<int,array<string,?string>> $images
 * @var \vakata\http\Uri $url
 * @var bool $light
 */
?>
<?php if (count($images)) : ?>
    <section class="home-section banners-section <?= $light ? 'white' : 'dark'; ?>">
        <div class="container">
            <?php if ($title) : ?>
                <div class="home-section__header">
                    <h2 class="section-title"><?= $this->e($title); ?></h2>
                </div>
            <?php endif; ?>
            <div class="row justify-content-center g-3">
                <?php foreach ($images as $item) : ?>
                    <div class="col-sm-6 col-lg-4">
                        <div class="banner-card">
                            <a href="<?= isset($item['link']) ? $this->e($url($item['link'])) : '#'; ?>"
                                aria-label="<?= $this->e($item['description'] ?? ''); ?>">
                                <?php if ($item['image']) : ?>
                                    <img alt="<?= $this->e($item['description'] ?? ''); ?>"
                                        src="<?= $this->e($url($item['image'])); ?>" />
                                <?php endif; ?>
                                <h3 class="banner-card__title"><?= $this->e($item['description'] ?? ''); ?></h3>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>