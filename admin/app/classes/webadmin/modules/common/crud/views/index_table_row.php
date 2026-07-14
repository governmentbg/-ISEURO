<?php
/**
 * @var \League\Plates\Template\Template $this
 * @var \vakata\http\Request $req
 * @var array<mixed,\vakata\html\TableColumn> $columns
 * @var \vakata\html\TableRow $row
 * @var string $cspNonce
 * @var \vakata\http\Uri $url
 * @var callable (string): string $asset
 * @var \vakata\intl\Intl $intl
 * @var callable (string): mixed $config
 */
?>
<tr class="<?= $this->e($row->getClass()) ?>" data-id='<?= $this->e($row->getAttr('id', '')) ?>'>
    <?php foreach ($columns as $column) : ?>
        <td class="<?= $this->e($column->getClass()) ?>" data-column="<?= $this->e($column->getName()) ?>">
        <?php
        if ($column->hasQuickFilter()) {
            $temp = explode('.', $column->getQuickFilter() ?? '');
            $filt = $row->getData();
            foreach ($temp as $part) {
                if (
                    $filt === null ||
                    !is_object($filt) ||
                    (!property_exists($filt, $part) && !method_exists($filt, '__get'))
                ) {
                    $filt = '';
                    break;
                }
                $filt = $filt->{$part};
            }
            echo '<i data-column="' . $this->e($column->getQuickFilter() ?? '') . '" ' .
                'data-value="' . htmlspecialchars((string)$filt, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '" ' .
                'class="quick-filter ui filter icon"></i>';
        }
        $temp = explode('.', $column->getName());
        $value = $row->getData();
        foreach ($temp as $part) {
            if (
                $value === null ||
                !is_object($value) ||
                (!property_exists($value, $part) && !method_exists($value, '__get'))
            ) {
                $value = '';
                break;
            }
            $value = $value->{$part};
        }
        if ($column->hasMap() && $column->getMap()) {
            $value = call_user_func($column->getMap(), $value, $row->getData());
        }
        echo $value instanceof \vakata\html\HTML ? (string)$value : $this->e((string)$value);
        ?>
        </td>
    <?php endforeach; ?>
    <td class="operations">
        <?php foreach ($row->getOperations() as $button) : ?>
            <a
                href="<?= $this->e($url($button->getAttr('href'))) ?>"
                class="ui <?= $this->e($button->getClass()) ?>"
                title="<?= $this->e($intl($button->getLabel())) ?>"
            >
                <i class="<?= $this->e($button->getIcon()) ?> icon"></i>
            </a>
        <?php endforeach; ?>
    </td>
</tr>