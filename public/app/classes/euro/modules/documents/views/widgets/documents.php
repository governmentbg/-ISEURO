<?php

use euro\modules\documents\data\DocumentEntity;
use vakata\collection\Collection;

/**
 * @var \League\Plates\Template\Template $this
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var Collection<int,DocumentEntity> $documents
 * @var callable $formatByteSize
 * @var callable $fileUrl
 */
?>
<?php if (count($documents)) : ?>
    <div class="container">
        <div class="row">
            <div class="download-links__container mb-5">
                <ul class="download-link__list row">
                    <?php foreach ($documents as $item) : ?>
                        <?php $file = $item->getFile(); ?>
                        <?php if ($file) : ?>
                            <li class="col-md-6">
                                <a class="download-link" target="_blank"
                                    href="<?= $this->e($url($fileUrl($file))); ?>">
                                    <h3 class="download-link__title"><?= $this->e($item->title); ?>
                                        <span class="dwonload-link__meta"><?= $this->e($file->ext()); ?></span>
                                        <span class="dwonload-link__meta">
                                            <?= $this->e($formatByteSize($file->size())); ?>
                                        </span>
                                    </h3>
                                </a>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
<?php endif; ?>