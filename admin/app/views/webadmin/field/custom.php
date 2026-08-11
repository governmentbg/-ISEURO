<?php

/**
 * @var \League\Plates\Template\Template $this
 * @var \vakata\html\Field $field
 * @var string $cspNonce
 */
if ($field->getOption('view')) {
    echo $this->insert(
        $field->getOption('view'),
        [
            'field' => $field
        ]
    );
}
