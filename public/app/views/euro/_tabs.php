<?php
/**
 * @var \League\Plates\Template\Template $this
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var array<int,\euro\modules\AbstractWidget> $widgets
 * @var string $title
 * @var ?bool $light
 */
?>
<section class="home-section<?= isset($light) && $light ? ' light' : ''; ?>">
    <div class="container">
        <div class="home-section__header">
            <h2 class="section-title"><?= $this->e($intl($title)); ?></h2>
        </div>
        <div class="row tabs-widget-container">
            <div class="tabs__container">
                <ul class="tabs nav" id="news-events-tab" role="tablist">
                    <?php foreach ($widgets as $key => $widget) : ?>
                        <li class="tabs__item" role="presentation">
                            <button class="btn tabs__btn<?= $key === 0 ? ' active' : ''; ?>"
                                id="btn-<?= $this->e($widget->getIdentifier()); ?>" data-bs-toggle="pill"
                                data-bs-target="#tab-<?= $this->e($widget->getIdentifier()); ?>" type="button"
                                role="tab" aria-controls="tab-<?= $this->e($widget->getIdentifier()); ?>"
                                aria-selected="<?= $key === 0 ? 'true' : 'false'; ?>">
                                <?= $this->e($widget->getTitle() ?? ''); ?>
                            </button>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="tab-content" id="news-events-tabContent">
                <?php foreach ($widgets as $key => $widget) : ?>
                    <div class="tab-pane fade<?= $key === 0 ? ' show active' : ''; ?>"
                        id="tab-<?= $this->e($widget->getIdentifier()); ?>" role="tabpanel"
                        aria-labelledby="btn-<?= $this->e($widget->getIdentifier()); ?>"
                        tabindex="<?= $this->e((string) $key); ?>">
                        <div class="home-section__header">
                            <h2 class="section-title-2">
                                <span aria-hidden="true">#</span><?= $this->e($widget->getTitle() ?? ''); ?>
                            </h2>
                        </div>
                        <div class="row g-3">
                            <?= $widget->render(); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>