<?php

declare(strict_types=1);

namespace euro\modules\questions\data;

use vakata\collection\Collection;
use vakata\database\DBException;
use vakata\database\DBInterface;
use vakata\database\schema\TableQueryMapped;

class QuestionsService
{
    public function __construct(protected DBInterface $db)
    {
    }
    /**
     * @param int $lang
     * @return TableQueryMapped<QuestionEntity>
     * @throws DBException
     */
    protected function repository(int $lang): TableQueryMapped
    {
        return $this->db->tableMapped('questions')
            ->filter('hidden', 0)
            ->filter('lang', $lang);
    }
    /**
     * @param int $lang
     * @param array<int,int> $tags
     * @return Collection<int,QuestionEntity>
     * @throws DBException
     */
    public function all(int $lang, array $tags = []): Collection
    {
        $base = $this->repository($lang)
            ->sort('pos', false);

        if (count($tags)) {
            $base->filter('tags.tag', $tags);
        }

        return $base->collection();
    }
}
