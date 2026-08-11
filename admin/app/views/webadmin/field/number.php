<?php

/**
 * @var \League\Plates\Template\Template $this
 * @var \vakata\html\Field $field
 */
$this->insert('webadmin::field/text', [ 'field' => $field->setType('number') ]);
