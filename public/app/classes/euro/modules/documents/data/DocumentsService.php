<?php

declare(strict_types=1);

namespace euro\modules\documents\data;

use vakata\collection\Collection;
use vakata\database\DBException;
use vakata\database\DBInterface;
use vakata\database\schema\TableQueryMapped;

class DocumentsService
{
    public function __construct(protected DBInterface $db)
    {
    }
    /**
     * @return TableQueryMapped<DocumentEntity>
     */
    protected function repository(int $lang): TableQueryMapped
    {
        return $this->db->tableMapped('documents')
            ->filter('hidden', 0)
            ->filter('lang', $lang);
    }
    /**
     * @param int $lang
     * @param array<int,int> $tags
     * @return Collection<int,DocumentEntity>
     * @throws DBException
     */
    public function lates(int $lang, array $tags = []): Collection
    {
        $base = $this->repository($lang)
            ->sort('_created', true);

        if (count($tags)) {
            $base->filter('tags.tag', $tags);
        }

        return $base->collection();
    }
}
