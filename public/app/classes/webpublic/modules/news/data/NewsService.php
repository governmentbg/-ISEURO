<?php

declare(strict_types=1);

namespace webpublic\modules\news\data;

use schema\NewsEntity;
use vakata\collection\Collection;
use vakata\database\DBInterface;
use vakata\database\schema\TableQueryMapped;
use webpublic\components\Site;

class NewsService
{
    public function __construct(
        protected DBInterface $db,
        protected Site $site
    ) {
    }

    /**
     * @return TableQueryMapped<NewsEntity>
     */
    protected function repository(): TableQueryMapped
    {
        return $this->db->tableMapped('news')
            ->filter('site', $this->site->id())
            ->with('uploads')
            ->where(
                'hidden = 0 AND visible_beg <= ? AND (visible_end IS NULL OR visible_end >= ?) AND _status = ?',
                [ date('Y-m-d H:i:s'), date('Y-m-d H:i:s'), 'published' ]
            );
    }

    public function single(int $id): ?NewsEntity
    {
        return $this->repository()
            ->filter('news', $id)
            ->select()[0] ?? null;
    }
    /**
     * @param integer $page
     * @return Collection<int,NewsEntity>
     */
    public function listing(int $tag = 0, int $page = 1, int $perpage = 25): Collection
    {
        $repo = $this->repository()
            ->paginate(max(1, $page), $perpage)
            ->order('fordate DESC, _created DESC');
        if ($tag) {
            $repo->filter('tags.tag', $tag);
        }
        return $repo->collection([ 'title', 'fordate', 'image' ]);
    }
    /**
     * @return Collection<int,NewsEntity>
     */
    public function top(int $tag = 0, int $limit = 3): Collection
    {
        $repo = $this->repository()
            ->limit($limit)
            ->sort('fordate', true);
        if ($tag) {
            $repo->filter('tags.tag', $tag);
        }
        return $repo->collection([ 'title', 'fordate', 'image' ]);
    }
}
