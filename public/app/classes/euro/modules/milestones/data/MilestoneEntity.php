<?php

declare(strict_types=1);

namespace euro\modules\milestones\data;

use vakata\database\schema\Entity;

class MilestoneEntity extends Entity
{
    public function getFordate(): int
    {
        return strtotime($this->fordate) ?: 0;
    }
}
