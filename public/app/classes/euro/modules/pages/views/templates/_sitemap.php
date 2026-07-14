<?php
/**
 * @var \League\Plates\Template\Template $this
 * @var \vakata\http\Uri $url
 * @var \webpublic\components\Menu $nodes
 */
?>
<ul>
<?php foreach ($nodes as $item) : ?>
    <li>
        <a href="<?= $this->e($url($item->url())); ?>"><?= $this->e($item->text()); ?></a>
        <?php if ($item->hasChildren()) : ?>
            <?= $this->insert('pages::templates/_sitemap', [ 'nodes' => $item->children() ]); ?>
        <?php endif; ?>
    </li>
<?php endforeach; ?>
</ul>