<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property ?string $name
 * @property ?int $loaded
 * @property ?int $dashboard
 * @property ?int $menu
 * @property ?string $parent
 * @property ?string $classname
 * @property ?int $pos
 * @property ?string $icon
 * @property ?string $color
 */
class ModulesEntity extends Entity
{
}
