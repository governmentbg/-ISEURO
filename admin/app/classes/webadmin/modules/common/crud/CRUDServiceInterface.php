<?php

declare(strict_types=1);

namespace webadmin\modules\common\crud;

use vakata\validation\Validator;
use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;

interface CRUDServiceInterface
{
    public function getValidator(bool $isCreate = false): Validator;
    /**
     * @param array<string,mixed> $data
     * @return Entity
     */
    public function insert(array $data = []): Entity;
    public function read(mixed $id): Entity;
    /**
     * @param mixed $id
     * @param array<string,mixed> $data
     * @return Entity
     */
    public function update(mixed $id, array $data = []): Entity;
    /**
     * @param mixed $id
     * @param array<string,mixed> $data
     * @return Entity
     */
    public function patch(mixed $id, array $data = []): Entity;
    public function delete(mixed $id): void;
    /**
     * @param array<string,mixed> $options
     * @return TableQueryMapped<Entity>
     */
    public function list(array $options): TableQueryMapped;
    /**
     * @return array<string,mixed>
     */
    public function listDefaults(): array;
    /**
     * @return array<string>
     */
    public function listColumns(): array;
    public function getFieldsNames(): array;
    public function getFields(): array;
    /**
     * @param Entity $entity
     * @return array<string,scalar|null>
     */
    public function getID(Entity $entity): array;
}
