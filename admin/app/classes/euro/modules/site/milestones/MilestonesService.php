<?php

declare(strict_types=1);

namespace euro\modules\site\milestones;

use webadmin\modules\common\crud\CRUDServiceVersionedInterface;
use webadmin\modules\common\crud\CRUDServiceVersionTrait;
use webadmin\modules\site\crud\CRUDService;

class MilestonesService extends CRUDService implements CRUDServiceVersionedInterface
{
    use CRUDServiceVersionTrait;

    public function listDefaults(): array
    {
        $params = parent::listDefaults();
        $params['o'] = 'fordate';
        $params['d'] = '1';

        return $params;
    }
    public function getLanguages(): array
    {
        return $this->user->languages;
    }
}