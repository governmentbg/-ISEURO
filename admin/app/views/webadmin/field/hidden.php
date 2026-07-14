<?php
/**
 * @var \League\Plates\Template\Template $this
 * @var \vakata\html\Field $field
 */
?>
<?php if (!$field->getOption('textOnly')) : ?>
<input
    type="hidden"
    <?= $this->insert('webadmin::field/attrs', [ 'attrs' => $field->getAttrs(), 'skip' => [], 'translate' => [] ]) ?>
    />
<?php endif ?>
