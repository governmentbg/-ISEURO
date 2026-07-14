<?php

declare(strict_types=1);

namespace webadmin\modules\common\crud;

use vakata\database\schema\Entity;

abstract class CRUDServiceVersioned extends CRUDService implements CRUDServiceVersionedInterface
{
    use CRUDServiceVersionTrait;

    public function insert(array $data = []): Entity
    {
        $entity = parent::insert($data);
        $this->version($entity, 0);
        return $entity;
    }
    public function update(mixed $id, array $data = []): Entity
    {
        $entity = parent::update($id, $data);
        $this->version($entity, 1);
        return $entity;
    }
    public function patch(mixed $id, array $data = []): Entity
    {
        $entity = parent::patch($id, $data);
        $this->version($entity, 1);
        return $entity;
    }
    public function delete(mixed $id): void
    {
        $entity = $this->read($id);
        parent::delete($id);
        $this->version($entity, 2);
    }
}
