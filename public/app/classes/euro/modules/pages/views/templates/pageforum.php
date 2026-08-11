<?php

use vakata\files\File;
/**
 * @var \League\Plates\Template\Template $this
 * @var \webpublic\components\Page $page
 * @var string $content
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var callable $fileUrl
 * @var array<int,array{name:string,position:string,image:?File,description:string}> $participants
 * @var string $agenda_intro
 * @var string $intro
 * @var array<int,array{time:string,title:string,description:string}> $agenda
 * @var ?string $generalinfo_title
 * @var ?string generalinfo_description
 */
?>
<?php
$this->layout(
    'euro::html',
    [
        'lang'      => $page->language()->code(),
        'title'     => $page->title(),
        'current'   => rtrim($page->url(), '*'),
        'meta'      => $page->settings()
    ]
);
?>
<?php $this->insert('euro::_header', [ 'menu' => $page->menu(), 'page' => $page ]); ?>
<main>
    <?= $intro; ?>
    <?php foreach ($widgets['before-main'] ?? [] as $widget) : ?>
        <?= $widget->render() ?>
    <?php endforeach ?>
    <section class="participants-container my-5">
        <div class="container">
            <h2 class="participants-container__title">Participants:</h2>
            <div class="participants">
            <?php foreach ($participants as $key => $item) : ?>
                <a class="participant" type="button" data-bs-toggle="modal"
                    data-bs-target="#participantsmodal<?= $this->e($key); ?>">
                    <?php if (isset($item['image'])) : ?>
                        <div class="participant__thumb">
                            <img src="<?= $this->e($url($fileUrl($item['image']), [ 'w' => 220, 'h' => 220 ])); ?>"
                                alt="<?= $this->e($item['name']); ?>" class="participant__img" />
                        </div>
                    <?php endif; ?>
                    <h3 class="participant__name"><?= $this->e($item['name']); ?></h3>
                    <p class="participant__descr"><?= $this->e($item['position']); ?></p>
                </a>
                <div class="conference-modal modal fade" id="participantsmodal<?= $this->e($key); ?>"
                    data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
                    aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h3 class="visually-hidden" id="staticBackdropLabel">Modal with info about <?= $this->e($item['name']); ?></h3>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body participant-modal">
                                <div class="row">
                                    <?php if (isset($item['image'])) : ?>
                                        <div class="col-md-4">
                                            <div class="participant__thumb">
                                                <img src="<?= $this->e($url($fileUrl($item['image']), [ 'w' => 550, 'h' => 550 ])); ?>"
                                                    alt="<?= $this->e($item['name']); ?>" class="participant__img" />
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    <div class="col-md-<?= $this->e(isset($item['image']) ? '8' : '12'); ?>">
                                        <h4 class="participant__name"><?= $this->e($item['name']); ?></h4>
                                        <p class="participant__descr"><?= $this->e($item['position']); ?></p>
                                        <?= $item['description']; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach ?>
            </div>
        </div>
    </section>
    <section class="programme">
        <div class="container">
            <h2 class="programme__title">Programme</h2>
            <div class="my-5">
                <?= $agenda_intro; ?>
            </div>
            <?php foreach ($agenda as $key => $item) : ?>
                <div class="schedule-event">
                    <div class="row g-3">
                        <div class="col-md-3 col-lg-2">
                            <p class="schedule-event__time"><?= $this->e($item['time']); ?></p></div>
                        <div class="col-md-9 col-lg-10">
                            <h3 class="schedule-event__title"><?= $this->e($item['title']); ?></h3>
                            <?php if (trim($item['description']) != '') : ?>
                                <?= $item['description']; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php if ($key < count($agenda) -1) : ?>
                    <hr />
                <?php endif; ?>
            <?php endforeach ?>
        </div>
    </section>
    <?php if (isset($generalinfo_title)) : ?>
        <section class="programme">
            <div class="container">
                <h2 class="programme__title"><?= $this->e($generalinfo_title); ?></h2>
                <div class="my-5">
                    <?= $generalinfo_description ?? ''; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
    <?php foreach ($widgets['after-main'] ?? [] as $widget) : ?>
        <?= $widget->render() ?>
    <?php endforeach ?>
</main>
<?php $this->insert('euro::_footer', [ 'page' => $page ]); ?>