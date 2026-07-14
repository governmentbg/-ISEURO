<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $template
 * @property string $name
 * @property string $base
 * @property int $is_default
 * @property ?int $child_default
 * @property ?string $widgets
 * @property ?string $zones
 * @property \vakata\collection\Collection<int,TemplatesEntity> $templates_2
 * @property \vakata\collection\Collection<int,TreeDataEntity> $tree_data
 * @property \vakata\collection\Collection<int,TreeDataPubEntity> $tree_data_pub
 * @property ?TemplatesEntity $templates_3
 */
class TemplatesEntity extends Entity
{
}
