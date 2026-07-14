<?php
/**
 * @var \League\Plates\Template\Template $this
 * @var \vakata\http\Request $req
 * @var string $cspNonce
 * @var array<\vakata\html\Button> $actions
 * @var \vakata\http\Uri $url
 * @var callable (string): string $asset
 * @var \vakata\intl\Intl $intl
 * @var callable (string): mixed $config
 */
?>
<?php foreach ($actions as $button) : ?>
    <a
        href="<?= $this->e($url($button->getAttr('href'))) ?>"
        class="ui <?= $this->e($button->getClass()) ?>"
    >
        <?php if ($button->getIcon()) : ?>
            <i class="<?= $this->e($button->getIcon()) ?> icon"></i>
        <?php endif ?>
        <?php if ($button->getLabel()) : ?>
            <?= $this->e($intl($button->getLabel())) ?>
        <?php endif ?>
    </a>
<?php endforeach; ?>