<?php
/**
 * @var \League\Plates\Template\Template $this
 * @var \webpublic\components\Page $page
 * @var callable (string, array<string,string>=, bool=): string $asset
 * @var callable (\vakata\files\File, int=, int=): string $upload
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var int $p
 * @var int $l
 * @var int $c
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var \vakata\collection\Collection<int,\schema\NewsEntity> $news
 */
?>
<?php
$this->layout('webpublic::html', [ 'title' => $page->title(), 'meta' => $page->meta() ]);
?>

<h1><?= $this->e($intl($page->site()->name())) ?></h1>
<hr />
<hr />

<h2>MENUS</h2>
TRANSLATIONS
<?php $this->insert('webpublic::_menu', [ 'menu' => $page->translations() ]); ?>
<hr />
MENU
<?php $this->insert('webpublic::_menu', [ 'menu' => $page->menu() ]); ?>
<hr />
BREADCRUMB
<?php $this->insert('webpublic::_menu', [ 'menu' => $page->breadcrumb() ]); ?>
<hr />
CHILDREN
<?php $this->insert('webpublic::_menu', [ 'menu' => $page->children() ]); ?>
<hr />
SIBLINGS
<?php $this->insert('webpublic::_menu', [ 'menu' => $page->siblings() ]); ?>
<hr />
<hr />

<h2>CONTENT</h2>
<h3>before</h3>
<?php foreach ($widgets['before-main'] ?? [] as $widget) : ?>
    <?= $widget->render() ?>
<?php endforeach ?>

<?php foreach ($news as $item) : ?>
    <p>
        <a href="<?= $this->e($url($page->url() . '/' . $item->news)) ?>">
            <strong><?= $this->e($item->title) ?></strong>
        </a>
    </p>
    <p><small><?= $this->e($item->fordate) ?></small></p>
    <?php if ($item->file()) : ?>
        <img src="<?= $this->e($upload($item->file(), 200, 100)) ?>" />
    <?php endif ?>
<?php endforeach ?>

<p>PAGING:</p>
<ul>
<li>page: <?= $this->e((string)$p) ?></li>
<li>perpage: <?= $this->e((string)$l) ?></li>
<li>count: <?= $this->e((string)$c) ?></li>
</ul>

<h3>after</h3>
<?php foreach ($widgets['before-main'] ?? [] as $widget) : ?>
    <?= $widget->render() ?>
<?php endforeach ?>
