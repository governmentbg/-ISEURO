<?php
/**
 * @var \League\Plates\Template\Template $this
 * @var \vakata\http\Request $req
 * @var \vakata\html\Form $form
 * @var string $cspNonce
 * @var array $data
 * @var array $fields
 * @var bool $clear
 * @var \vakata\http\Uri $url
 * @var callable (string): string $asset
 * @var \vakata\intl\Intl $intl
 * @var callable (string): mixed $config
 */
?>
<form class="ui form" method="get">
    <?php foreach ($data as $k => $v) : ?>
        <?php
        if (in_array($k, $fields)) {
            continue;
        }
        ?>
        <?php if (is_array($v)) : ?>
            <?php
            $not = false;
            if (array_keys($v)[0] === 'not') {
                $not = true;
                $v = $v['not'];
            }
            ?>
            <?php foreach ($v as $kk => $vv) : ?>
                <input type="hidden" name="<?= $k ?><?= $not ? '[not]' : '' ?>[<?= !is_numeric($kk) ? $kk : '' ?>]"
                    value="<?= $this->e($vv) ?>" />
            <?php endforeach ?>
        <?php else : ?>
            <input type="hidden" name="<?= $k ?>" value="<?= $this->e($k === 'p' ? 1 : $v) ?>" />
        <?php endif ?>
    <?php endforeach ?>

    <?= $this->insert('webadmin::form', [ 'form' => $form ]) ?>

    <div class="ui center aligned green secondary segment">
        <button class="ui tiny green submit button"><?= $this->e($intl('common.filter.filter')) ?></button>
        <?php if ($clear) : ?>
            <?php
            $temp = $data;
            foreach ($fields as $name) {
                unset($temp[$name]);
            }
            $temp['p'] = 1;
            ?>
            <a class="ui tiny basic button" href="?<?= http_build_query($temp) ?>">
                <?= $this->e($intl('common.filter.clear')) ?>
            </a>
        <?php endif ?>
    </div>

</form>
