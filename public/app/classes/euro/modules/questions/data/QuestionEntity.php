<?php

declare(strict_types=1);

namespace euro\modules\questions\data;

use vakata\database\schema\Entity;
use vakata\files\File;

class QuestionEntity extends Entity
{
    public function getImage(): ?File
    {
        return ($relation = $this->relatedRow('uploads')) ?
            $relation->file :
            null;
    }
}
