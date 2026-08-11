<?php
/**
 * @var \League\Plates\Template\Template $this
 * @var \webpublic\components\Page $page
 * @var \vakata\http\Uri $url
 * @var callable (string, array<string,string>=, bool=): string $asset
 * @var callable (\vakata\files\File, int=, int=): string $upload
 * @var \vakata\intl\Intl $intl
 * @var int $p
 * @var int $l
 * @var int $c
 * @var array<string,array<\webpublic\modules\WidgetInterface>> $widgets
 * @var \vakata\collection\Collection<int,\schema\GalleriesEntity> $galleries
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

<?php foreach ($galleries as $item) : ?>
    <p>
        <strong><?= $this->e($item->title) ?></strong>
    </p>
    <p><small><?= $this->e($item->fordate) ?></small></p>
    <?php foreach ($item->images() as $image) : ?>
        <img src="<?= $this->e($upload($image, 200, 100)) ?>" />
    <?php endforeach ?>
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
