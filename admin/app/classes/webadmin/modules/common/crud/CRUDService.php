<?php

declare(strict_types=1);

namespace webadmin\modules\common\crud;

use vakata\validation\Validator;
use vakata\collection\Collection;
use vakata\database\DBInterface;
use vakata\database\DBException;
use vakata\database\schema\Entity;
use vakata\database\schema\Table;
use vakata\database\schema\TableColumn;
use vakata\database\schema\TableQueryMapped;
use vakata\user\User;

abstract class CRUDService implements CRUDServiceInterface
{
    protected DBInterface $db;
    protected User $user;
    protected Table $definition;
    protected string $table;
    protected string $module;

    public function __construct(DBInterface $db, User $user, string $table = null)
    {
        $this->db = $db;
        $this->user = $user;
        $this->table = $table ?? strtolower(
            preg_replace('(Service$)', '', basename(str_replace('\\', '/', get_class($this)))) ?? ''
        );
        $this->module = $this->table;
        $this->definition = $this->db->definition($this->table);
    }
    /**
     * @return TableQueryMapped<Entity>
     */
    protected function repository(): TableQueryMapped
    {
        return $this->db->tableMapped($this->table);
    }

    protected function create(): object
    {
        return new \stdClass();
    }

    public function getValidator(bool $isCreate = false): Validator
    {
        $validator = new Validator();
        foreach ($this->getFields() as $name => $column) {
            if (!$column['nullable'] && $column['default'] === null) {
                $validator->required($name);
            } else {
                $validator->optional($name);
            }
            switch ($column['type']) {
                case 'int':
                    $validator->int('integer');
                    break;
                case 'float':
                    $validator->float('float');
                    break;
                case 'enum':
                    $validator->inArray($column['values']);
                    break;
                case 'date':
                case 'datetime':
                    $validator->date(null, 'date');
                    break;
                case 'text':
                    if (isset($column['length']) && (int)$column['length']) {
                        $validator->maxLength((int)$column['length']);
                    }
                    break;
            }
        }
        // override parent function so that there is no validation on primary key columns
        // primary key validation can be added manually in classes that extend this one
        foreach ($this->definition->getPrimaryKey() as $name) {
            $validator->remove($name);
        }
        return $validator;
    }
    /**
     * @param array<string,mixed> $data
     * @param Entity $entity
     * @param boolean $isCreate
     * @return void
     */
    /** @SuppressWarnings(PHPMD.UnusedFormalParameter) */
    protected function validate(array $data, Entity $entity, bool $isCreate = false): void
    {
        $errors = $this->getValidator($isCreate)->run($data);
        if (count($errors)) {
            foreach ($errors as $k => $v) {
                if (!$v['message']) {
                    $errors[$k]['message'] = 'validation.' . $v['key'] . '.' . $v['rule'];
                }
            }
            throw (new CRUDException("validation", 400))->setErrors($errors);
        }
    }
    /**
     * @param Entity $entity
     * @param array<string,mixed> $data
     * @param boolean $isCreate
     * @return Entity
     */
    protected function populate(Entity $entity, array $data = [], bool $isCreate = false): Entity
    {
        foreach ($this->getFields() as $k => $v) {
            if ($v['type'] === 'text' && isset($data[$k]) && is_string($data[$k])) {
                $data[$k] = trim($data[$k]);
            }
        }
        $this->validate($data, $entity, $isCreate);
        foreach ($data as $k => $v) {
            $entity->{$k} = $v;
        }
        return $entity;
    }
    /**
     * @param array<string,mixed> $data
     * @return Entity
     */
    public function insert(array $data = []): Entity
    {
        $entity = $this->repository()->create();
        if (!($entity instanceof Entity)) {
            throw new CRUDException("Can not create");
        }
        $entity = $this->populate($entity, $data, true);
        /**
         * @var Entity
         */
        $entity = $this->db->getMapper($this->table)->save($entity);
        /* @phan-suppress-next-line PhanTypeMismatchReturn */
        return $entity;
    }
    public function read(mixed $id): Entity
    {
        $entity = $this->repository()->find($id);
        if (!$entity) {
            throw new CRUDException('Record not found');
        }
        return $entity;
    }
    /**
     * @param mixed $id
     * @param array<string,mixed> $data
     * @return Entity
     */
    public function update(mixed $id, array $data = []): Entity
    {
        $entity = $this->read($id);
        $entity = $this->populate($entity, $data);
        /**
         * @var Entity
         */
        $entity = $this->db->getMapper($this->table)->save($entity);
        /* @phan-suppress-next-line PhanTypeMismatchReturn */
        return $entity;
    }
    /**
     * @param mixed $id
     * @param array<string,mixed> $data
     * @return Entity
     */
    public function patch(mixed $id, array $data = []): Entity
    {
        $entity = $this->read($id);
        foreach ($this->getFieldsNames() as $field) {
            if (!isset($data[$field])) {
                $data[$field] = $entity->{$field};
            }
        }
        return $this->update($id, $data);
    }
    public function delete(mixed $id): void
    {
        $this->db->getMapper($this->table)->delete($this->read($id));
    }
    /**
     * @param array<string,mixed> $options
     * @return TableQueryMapped<Entity>
     */
    public function list(array $options): TableQueryMapped
    {
        $repository = $this->repository();
        if (!isset($options['p']) || (int)$options['p'] < 1) {
            $options['p'] = 1;
        }
        if (!isset($options['l'])) {
            $options['l'] = 25;
        }
        if ($options['l'] !== 'all') {
            $options['l'] = (int)$options['l'];
            if (!$options['l']) {
                $options['l'] = 25;
            }
        }
        if ($options['l'] !== 'all') {
            $repository->limit($options['l'], ((int)$options['p'] - 1) * $options['l']);
        }
        foreach ($options as $k => $v) {
            switch ($k) {
                case 'd':
                case 'p':
                case 'l':
                    break;
                case 'o':
                    try {
                        $repository->sort($v, isset($options['d']) && (int)$options['d'] ? true : false);
                    } catch (DBException $ignore) {
                    }
                    break;
                case 'q':
                    $this->search($v, $repository);
                    break;
                default:
                    try {
                        $repository->filter($k, $v);
                    } catch (DBException $ignore) {
                    }
                    break;
            }
        }
        return $repository;//->columns($this->listColumns());
    }
    /**
     * @return array<string,mixed>
     */
    public function listDefaults(): array
    {
        return [ 'l' => 25, 'p' => 1 ];
    }
    /**
     * @return array<string>
     */
    public function listColumns(): array
    {
        return $this->getFieldsNames();
    }
    /**
     * @param string $q
     * @param TableQueryMapped<Entity> $repository
     * @return void
     */
    protected function search(string $q, TableQueryMapped $repository): void
    {
        try {
            $sql = [];
            $par = [];
            $table = $this->definition->getName();
            foreach ($this->getFields() as $name => $column) {
                if ($column['type'] === 'text') {
                    $sql[] = $table . '.' . $name . ' = ?';
                    $par[] = $q;
                    switch ($this->db->driverName()) {
                        case 'postgre':
                            $sql[] = $table . '.' . $name . ' ILIKE ?';
                            $par[] = '%' . str_replace(['%', '_'], ['\\%','\\_'], $q) . '%';
                            break;
                        case 'oracle':
                            $sql[] = 'UPPER(' . $table . '.' . $name . ') LIKE ?';
                            $par[] = '%' . str_replace(['%', '_'], ['\\%','\\_'], mb_strtoupper($q)) . '%';
                            break;
                        default:
                            $sql[] = $table . '.' . $name . ' LIKE ?';
                            $par[] = '%' . str_replace(['%', '_'], ['\\%','\\_'], $q) . '%';
                            break;
                    }
                }
                if ($column['type'] === 'int' && is_numeric($q)) {
                    $sql[] = $table . '.' . $name . ' = ?';
                    $par[] = $q;
                }
            }
            if (count($sql)) {
                $repository->where("(" . implode(" OR ", $sql) . ")", $par);
            }
        } catch (DBException $ignore) {
        }
    }

    /**
     * @return array<string>
     */
    public function getFieldsNames(): array
    {
        return array_keys($this->getFields());
    }
    /**
     * @return array<string,array<string,mixed>>
     */
    public function getFields(): array
    {
        $cols = Collection::from($this->definition->getFullColumns())
            ->map(function (TableColumn $v) {
                $type = $v->getType();
                // fix for text columns not having a default
                $default = $v->getDefault();
                if (
                    $default === null &&
                    !$v->isNullable() &&
                    in_array($type, ['tinytext', 'text', 'mediumtext', 'longtext'])
                ) {
                    $default = '';
                }
                return [
                    'name'     => $v->getName(),
                    'type'     => $v->getBasicType(),
                    'null'     => $v->isNullable(),
                    'values'   => $v->getValues(),
                    'nullable' => $v->isNullable(),
                    'default'  => $default,
                    'length'   => $v->hasLength() ? $v->getLength() : null
                ];
            });
        return $cols->toArray();
    }
    /**
     * @param Entity $entity
     * @return array<string,scalar|null>
     */
    public function getID(Entity $entity): array
    {
        return $this->db->getMapper($this->table)->id($entity);
    }
    /** @SuppressWarnings(PHPMD.UnusedFormalParameter) */
    public function version(Entity $entity, int $reason = 0, bool $modifyLast = false): void
    {
    }
    /** @SuppressWarnings(PHPMD.UnusedFormalParameter) */
    public function versions(Entity $entity, ?int $version = null): array
    {
        return [];
    }
}
