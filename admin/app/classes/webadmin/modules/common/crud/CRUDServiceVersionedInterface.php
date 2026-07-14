<?php

declare(strict_types=1);

namespace webadmin\modules\common\crud;

use vakata\database\schema\Entity;

interface CRUDServiceVersionedInterface
{
    public function version(Entity $entity, int $reason = 0, bool $modifyLast = false): void;
    /**
     * @param Entity $entity
     * @param integer|null $version
     * @return array<array<string,mixed>>
     */
    public function versions(Entity $entity, ?int $version = null): array;
}
