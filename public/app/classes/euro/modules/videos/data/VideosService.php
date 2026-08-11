<?php

declare(strict_types=1);

namespace euro\modules\videos\data;

use vakata\collection\Collection;
use vakata\database\DBException;
use vakata\database\DBInterface;
use vakata\database\schema\TableQueryMapped;

class VideosService
{
    public function __construct(protected DBInterface $db)
    {
    }
    /**
     * @return TableQueryMapped<VideoEntity>
     */
    protected function repository(int $lang): TableQueryMapped
    {
        return $this->db->tableMapped('videos')
            ->where(
                'hidden = 0 AND visible_beg <= ? AND (visible_end IS NULL OR visible_end >= ?)',
                [ date('Y-m-d H:i:s'), date('Y-m-d H:i:s') ]
            )
            ->filter('lang', $lang);
    }
    public function single(int $lang, int $id): ?VideoEntity
    {
        return $this->repository($lang)
            ->filter('video', $id)
            ->select()[0] ?? null;
    }
    /**
     * @param int $lang
     * @param array<int,int> $tags
     * @param int $page
     * @param int $perPage
     * @return array{videos:Collection<int,VideoEntity>,count:int}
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
            'videos'    => $base->collection(),
            'count'     => $base->count()
        ];
    }
    /**
     * @param int $lang
     * @param array<int,int> $tags
     * @param array<int,int> $exclude
     * @param int $limit
     * @return Collection<int,\euro\modules\videos\data\VideoEntity>
     * @throws DBException
     */
    public function lates(int $lang, array $tags = [], array $exclude = [], int $limit = 3): Collection
    {
        $base = $this->repository($lang)
            ->limit($limit)
            ->sort('fordate', true);

        if (count($tags)) {
            $base->filter('tags.tag', $tags);
        }
        if ($exclude) {
            $base->filter('video', $exclude, true);
        }

        return $base->collection();
    }
}
