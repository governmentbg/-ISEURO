<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $tag
 * @property string $name
 * @property \vakata\collection\Collection<int,NewsEntity> $news
 * @property \vakata\collection\Collection<int,GalleriesEntity> $galleries
 */
class TagsEntity extends Entity
{
}
