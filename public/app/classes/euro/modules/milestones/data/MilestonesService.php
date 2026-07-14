<?php

declare(strict_types=1);

namespace euro\modules\milestones\data;

use vakata\collection\Collection;
use vakata\database\DBException;
use vakata\database\DBInterface;
use vakata\database\schema\TableQueryMapped;

class MilestonesService
{
    public function __construct(protected DBInterface $db)
    {
    }
    /**
     * @param int $lang
     * @return TableQueryMapped<MilestoneEntity>
     * @throws DBException
     */
    protected function repository(int $lang): TableQueryMapped
    {
        return $this->db->tableMapped('milestones')
            ->filter('hidden', 0)
            ->filter('lang', $lang);
    }
    /**
     * @param int $lang
     * @return Collection<int,\euro\modules\milestones\data\MilestoneEntity>
     * @throws DBException
     */
    public function all(int $lang): Collection
    {
        return $this->repository($lang)
            ->sort('fordate', false)
            ->collection();
    }
}
