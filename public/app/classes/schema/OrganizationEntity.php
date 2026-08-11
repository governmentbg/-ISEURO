<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $org
 * @property int $lft
 * @property int $rgt
 * @property int $lvl
 * @property ?int $pid
 * @property int $pos
 * @property string $title
 * @property ?string $properties
 * @property \vakata\collection\Collection<int,OrganizationEntity> $organization_2
 * @property \vakata\collection\Collection<int,UsersEntity> $users
 * @property \vakata\collection\Collection<int,NewsEntity> $news
 * @property \vakata\collection\Collection<int,GalleriesEntity> $galleries
 * @property ?OrganizationEntity $organization_3
 */
class OrganizationEntity extends Entity
{
}
