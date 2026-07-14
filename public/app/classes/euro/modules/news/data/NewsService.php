<?php

declare(strict_types=1);

namespace euro\modules\news\data;

use vakata\collection\Collection;
use vakata\database\DBException;
use vakata\database\DBInterface;
use vakata\database\schema\TableQueryMapped;

class NewsService
{
    public function __construct(protected DBInterface $db)
    {
    }
    /**
     * @param int $lang
     * @return TableQueryMapped<NewsEntity>
     * @throws DBException
     */
    protected function repository(int $lang): TableQueryMapped
    {
        return $this->db->tableMapped('news')
            ->where(
                'hidden = 0 AND visible_beg <= ? AND (visible_end IS NULL OR visible_end >= ?)',
                [ date('Y-m-d H:i:s'), date('Y-m-d H:i:s') ]
            )
            ->filter('lang', $lang);
    }
    /**
     * @param int $lang
     * @param int $id
     * @return null|NewsEntity
     * @throws DBException
     */
    public function single(int $lang, int $id): ?NewsEntity
    {
        return $this->repository($lang)
            ->filter('news', $id)
            ->select()[0] ?? null;
    }
    /**
     * @param int $lang
     * @param array<int,int> $tags
     * @param int $page
     * @param int $perPage
     * @return array{news:Collection<int,NewsEntity>,count:int}
     * @throws DBException
     */
    public function list(int $lang, array $tags = [], int $page = 1, int $perPage = 10): array
    {
        $base = $this->repository($lang)
            ->sort('fordate', true)
            ->paginate($page, $perPage);

        if (count($tags)) {
            $base->filter('tags.tag', $tags);
        }

        return [
            'news'  => $base->collection(),
            'count' => $base->count()
        ];
    }
    /**
     * @param int $skip
     * @param int $lang
     * @param array<int,int> $tags
     * @param int $limit
     * @return Collection<int,NewsEntity>
     * @throws DBException
     */
    public function related(int $skip, int $lang, array $tags = [], int $limit = 3): Collection
    {
        $base = $this->repository($lang)
            ->filter('news', $skip, true)
            ->limit($limit)
            ->sort('fordate', true);

        if (count($tags)) {
            $base->filter('tags.tag', $tags);
        }

        return $base->collection();
    }
    /**
     * @param int $lang
     * @param array<int,int> $tags
     * @param int $limit
     * @return Collection<int,NewsEntity>
     * @throws DBException
     */
    public function lates(int $lang, array $tags = [], int $limit = 3): Collection
    {
        $base = $this->repository($lang)
            ->limit($limit)
            ->sort('fordate', true);

        if (count($tags)) {
            $base->filter('tags.tag', $tags);
        }

        return $base->collection();
    }
}
