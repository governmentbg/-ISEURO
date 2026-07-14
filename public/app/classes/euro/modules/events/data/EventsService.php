<?php

declare(strict_types=1);

namespace euro\modules\events\data;

use vakata\collection\Collection;
use vakata\database\DBException;
use vakata\database\DBInterface;
use vakata\database\schema\TableQueryMapped;

class EventsService
{
    public function __construct(protected DBInterface $db)
    {
    }
    /**
     * @param int $lang
     * @return TableQueryMapped<EventEntity>
     * @throws DBException
     */
    protected function repository(int $lang): TableQueryMapped
    {
        return $this->db->tableMapped('events')
            ->filter('hidden', 0)
            ->filter('lang', $lang);
    }
    /**
     * @param int $lang
     * @param int $id
     * @return null|EventEntity
     * @throws DBException
     */
    public function single(int $lang, int $id): ?EventEntity
    {
        return $this->repository($lang)
            ->filter('event', $id)
            ->select()[0] ?? null;
    }
    /**
     * @param int $lang
     * @param array <int,int> $tags
     * @return array{events:Collection<int,EventEntity>,count:int}
     * @throws DBException
     */
    public function list(int $lang, array $tags = [], int $page = 1, int $perPage = 10): array
    {
        $base = $this->repository($lang)
            ->sort('start_date', true)
            ->where('end_date < ?', [ date('Y-m-d H:i:s') ])
            ->paginate($page, $perPage);

        if (count($tags)) {
            $base->filter('tags.tag', $tags);
        }

        return [
            'events'    => $base->collection(),
            'count'     => $base->count()
        ];
    }
    /**
     * @param int $lang
     * @param array<int,int> $tags
     * @return Collection<int,EventEntity>
     * @throws DBException
     */
    public function upcoming(int $lang, array $tags = []): Collection
    {
        $base = $this->repository($lang)
            ->sort('start_date', true)
            ->where('end_date > ?', [ date('Y-m-d H:i:s') ]);

        if (count($tags)) {
            $base->filter('tags.tag', $tags);
        }

        return $base->collection();
    }
    /**
     * @param int $lang
     * @param array<int,int> $tags
     * @param int $limit
     * @return Collection<int,EventEntity>
     * @throws DBException
     */
    public function lates(int $lang, array $tags = [], int $limit = 6): Collection
    {
        $base = $this->repository($lang)
            ->limit($limit)
            ->sort('start_date', true);

        if (count($tags)) {
            $base->filter('tags.tag', $tags);
        }

        return $base->collection();
    }
}
