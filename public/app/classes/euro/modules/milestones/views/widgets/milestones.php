<?php

use euro\modules\milestones\data\MilestoneEntity;
use vakata\collection\Collection;

/**
 * @var \League\Plates\Template\Template $this
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var ?string $title
 * @var Collection<int,Collection<int,MilestoneEntity>> $milestones
 */
?>
<div class="home-section home-section--timeline flex-column">
    <?php if (isset($title)) : ?>
        <div class="container">
            <div class="section-header">
                <h1 class="section-title"><?= $this->e($title); ?></h1>
            </div>
        </div>
    <?php endif; ?>
    <?php if (count($milestones)) : ?>
        <div class="timeline__container container-fluid" aria-hidden="true">
            <div class="timeline__nav">
                <button id="tmlnPrev" class="timeline__prev btn"
                    aria-label="<?= $this->e($intl('milestones.prev')); ?>">
                </button>
                <button id="tmlnNext" class="timeline__next btn"
                    aria-label="<?= $this->e($intl('milestones.next')); ?>">
                </button>
            </div>
            <div class="timeline">
                <?php foreach ($milestones as $row) : ?>
                    <div class="timeline__col">
                        <?php foreach ($row as $item) : ?>
                            <div class="timeline__item">
                                <div class="btn timeline__btn" data-bs-toggle="modal"
                                    data-bs-target="#timelineItem-<?= $this->e($item->milestone); ?>">
                                    <div class="timeline__btn__title">
                                        <?= $this->e($intl->date('short', $item->getFordate())); ?>
                                    </div>
                                    <p class="timeline__btn__content"><?= $this->e($item->title); ?></p>
                                    <div class="timeline__btn__category">
                                        <small><?= $this->e($item->organization);?></small>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div>
            <div class="visually-hidden">
                <h3><?= $this->e($intl('milestones.chronology')); ?></h3>
                <ul>
                    <?php foreach ($milestones as $row) : ?>
                        <?php foreach ($row as $item) : ?>
                            <li>
                                <button data-bs-toggle="modal"
                                    data-bs-target="#timelineItem-<?= $this->e($item->milestone); ?>">
                                    <?= $this->e($intl->date('short', $item->getFordate())); ?> -
                                    <?= $this->e($item->title); ?>
                                </button>
                            </li>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <?php foreach ($milestones as $row) : ?>
            <?php foreach ($row as $item) : ?>
                <div class="timeline__modal modal fade" id="timelineItem-<?= $this->e($item->milestone); ?>"
                    tabindex="-1" aria-labelledby="timelineItem-<?= $this->e($item->milestone); ?>-Label"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title visually-hidden"
                                    id="timelineItem-<?= $this->e($item->milestone); ?>-Label">
                                    <?= $this->e($intl('milestones.modal.title')); ?>
                                </h4>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="<?= $this->e($intl('milestones.modal.close')); ?>"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-4" aria-hidden="true">
                                        <h4 class="timeline__modal__title fs-5">
                                            <span class="date">
                                                <?= $this->e($intl->date('short', $item->getFordate())); ?>
                                            </span>
                                            <span class="label"><?= $this->e($intl('milestones.modal.org')); ?></span>
                                            <span class="institution"><?= $this->e($item->organization); ?></span>
                                        </h4>
                                    </div>
                                    <div class="col-md-8"><?= $item->content; ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endforeach; ?>
    <?php endif; ?>
</div>