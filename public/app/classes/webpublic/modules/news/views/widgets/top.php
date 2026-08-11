<?php

/**
 * @var \League\Plates\Template\Template $this
 * @var callable (\vakata\files\File, int=, int=): string $upload
 * @var \vakata\http\Uri $url
 * @var \vakata\collection\Collection<int,\schema\NewsEntity> $news
 */
?>
WIDGET TOP NEWS
<?php foreach ($news as $item) : ?>
    <p>
        <a href="<?= $this->e($url('bg/news/' . $item->news)) ?>">
            <strong><?= $this->e($item->title) ?></strong>
        </a>
    </p>
    <p><small><?= $this->e($item->fordate) ?></small></p>
    <?php if ($item->file()) : ?>
        <img src="<?= $this->e($upload($item->file(), 200, 100)) ?>" />
    <?php endif ?>
<?php endforeach ?>
