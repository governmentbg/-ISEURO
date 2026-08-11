<?php

declare(strict_types=1);

namespace euro\modules\documents\data;

use vakata\database\schema\Entity;
use vakata\files\File;

class DocumentEntity extends Entity
{
    public function getFile(): ?File
    {
        return ($relation = $this->relatedRow('uploads')) ?
            $relation->file :
            null;
    }
}
