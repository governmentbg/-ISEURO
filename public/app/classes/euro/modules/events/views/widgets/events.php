<?php
/**
 * @var \League\Plates\Template\Template $this
 * @var \vakata\collection\Collection<int,\euro\modules\events\data\EventEntity> $events
 * @var ?string $link
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 */
?>
<div class="row">
    <?php foreach ($events as $item) : ?>
        <div class="col-md-6 col-lg-4">
            <a href="<?= $this->e($url(($link ?? 'events') . '/' . $item->getUrl())); ?>" class="event">
                <div class="event__date" aria-hidden="true">
                    <?= $this->e(date('d.m', $item->getStartDate())); ?>
                    <span><?= $this->e(date('Y', $item->getStartDate())); ?></span>
                </div>
                <h3 class="event__title">
                    <span class="visually-hidden"><?= $this->e(date('d.m.Y', $item->getStartDate())); ?></span>
                    <?= $this->e($item->title); ?>
                    <?php $place = $item->getPlace(); ?>
                    <span class="visually-hidden">
                        <?= $this->e($place); ?>
                    </span>
                </h3>
                <small class="event__meta" aria-hidden="true">
                    <?= $this->e($place); ?>
                </small>
            </a>
        </div>
    <?php endforeach; ?>
</div>
<?php if (isset($link)) : ?>
    <div class="col-12 mt-5">
        <div class="home-section__header">
            <h2 class="section-title-2"><span aria-hidden="true">#</span><?= $this->e($intl('events.all')); ?></h2>
            <a href="<?= $this->e($url($link)); ?>" class="home-section__more"><?= $this->e($intl('events.all')); ?></a>
        </div>
    </div>
<?php endif; ?>