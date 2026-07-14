<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $lang
 * @property string $code
 * @property string $name
 * @property string $local
 * @property \vakata\collection\Collection<int,NewsEntity> $news
 * @property \vakata\collection\Collection<int,GalleriesEntity> $galleries
 * @property \vakata\collection\Collection<int,SearchIndexEntity> $search_index
 * @property \vakata\collection\Collection<int,SitesEntity> $sites
 * @property \vakata\collection\Collection<int,TreeDataEntity> $tree_data
 * @property \vakata\collection\Collection<int,TreeDataPubEntity> $tree_data_pub
 * @property \vakata\collection\Collection<int,UsersEntity> $users
 */
class LanguagesEntity extends Entity
{
}
