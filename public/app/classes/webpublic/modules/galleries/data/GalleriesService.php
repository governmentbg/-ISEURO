<?php

declare(strict_types=1);

namespace webpublic\modules\galleries\data;

use vakata\collection\Collection;
use vakata\database\DBInterface;
use vakata\database\schema\TableQueryMapped;
use webpublic\components\Site;

class GalleriesService
{
    public function __construct(
        protected DBInterface $db,
        protected Site $site
    ) {
    }

    /**
     * @return TableQueryMapped<\schema\GalleriesEntity>
     */
    protected function repository(): TableQueryMapped
    {
        return $this->db->tableMapped('galleries')
            ->filter('site', $this->site->id())
            ->with('gallery_images.uploads')
            ->where(
                'hidden = 0 AND visible_beg <= ? AND (visible_end IS NULL OR visible_end >= ?) AND _status = ?',
                [ date('Y-m-d H:i:s'), date('Y-m-d H:i:s'), 'published' ]
            );
    }

    /**
     * @param integer $page
     * @return Collection<int,\schema\GalleriesEntity>
     */
    public function listing(int $tag = 0, int $page = 1, int $perpage = 25): Collection
    {
        $repo = $this->repository()
            ->paginate(max(1, $page), $perpage)
            ->order('fordate DESC, _created DESC');
        if ($tag) {
            $repo->filter('tags.tag', $tag);
        }
        return $repo->collection();
    }
}
