<?php

declare(strict_types=1);

namespace webadmin\modules\administration\groups;

use vakata\user\UserManagementInterface;
use webadmin\modules\common\crud\CRUDException;
use webadmin\modules\common\crud\CRUDServiceVersioned;
use vakata\database\DBInterface;
use vakata\user\User;
use vakata\user\Group;
use vakata\validation\Validator;
use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;
use vakata\di\DIInterface;

class GroupsService extends CRUDServiceVersioned
{
    protected UserManagementInterface $usrm;
    protected DIInterface $di;
    protected static array $modules = [];

    public static function modules(array $modules): void
    {
        self::$modules = $modules;
    }

    public function __construct(DBInterface $db, User $user, UserManagementInterface $usrm, DIInterface $di)
    {
        parent::__construct($db, $user, 'grps');
        $this->module     = 'groups';
        $this->usrm       = $usrm;
        $this->di         = $di;
    }
    /**
     * @return TableQueryMapped<Entity>
     */
    protected function repository(): TableQueryMapped
    {
        return $this->db->tableMapped($this->table);
    }
    /**
     * @return array<string,string>
     */
    public function getStoredPermissions(): array
    {
        $stored = $this->usrm->permissions();
        $methods = [];
        $modules = self::$modules;
        foreach ($modules as $name => $class) {
            $reflection = new \ReflectionClass($class);
            if ($reflection->isAbstract()) {
                continue;
            }
            $methods[$name] = $name;
            foreach ($reflection->getMethods(\ReflectionMethod::IS_PUBLIC) as $method) {
                if ($method->isStatic() && $method->name === 'permissions') {
                    foreach ($this->di->invoke($class, $method->name) as $k => $v) {
                        $k = is_int($k) ? $v : $k;
                        $methods[$k] = $v;
                    }
                }
            }
        }
        $rslt = [];
        foreach ($methods as $k => $v) {
            if (in_array($k, $stored)) {
                $rslt[$k] = $v;
            }
        }
        /* @phan-suppress-next-line PhanPartialTypeMismatchReturn */
        return $rslt;
    }

    public function getValidator(bool $isCreate = false): Validator
    {
        $validator = parent::getValidator($isCreate);
        $validator->required('name', 'required');
        return $validator;
    }
    public function insert(array $data = []): Entity
    {
        if ($this->usrm->groupExists((string)$data['name'])) {
            throw new CRUDException('modules.groups.groupalreadyexists');
        }
        $group = new Group('', $data['name'] ?? '');
        if (isset($data['permissions']) && is_array($data['permissions'])) {
            foreach ($data['permissions'] as $permission) {
                $group->addPermission($permission);
            }
        }
        if (isset($data['additional']) && is_array($data['additional'])) {
            foreach ($data['additional'] as $permission) {
                $group->addPermission($permission);
            }
        }
        $this->usrm->saveGroup($group);
        $entity = $this->read($group->getID());
        $this->version($entity, 0, true);
        return $entity;
    }
    public function read(mixed $id): Entity
    {
        $entity = parent::read($id);
        $entity->permissions = $this->usrm->getGroup((string)$entity->grp)->getPermissions();
        $entity->additional = $this->usrm->getGroup((string)$entity->grp)->getPermissions();
        return $entity;
    }
    public function update(mixed $id, array $data = []): Entity
    {
        $group = $this->usrm->getGroup((string)($id['grp'] ?? ''));
        $group->setName($data['name'] ?? '');
        if (!isset($data['permissions']) || !is_array($data['permissions'])) {
            $data['permissions'] = [];
        }
        if (!isset($data['additional']) || !is_array($data['additional'])) {
            $data['additional'] = [];
        }
        foreach ($group->getPermissions() as $permission) {
            if (!in_array($permission, $data['permissions']) && !in_array($permission, $data['additional'])) {
                $group->deletePermission($permission);
            }
        }
        foreach ($data['permissions'] as $permission) {
            if (!$group->hasPermission($permission)) {
                $group->addPermission($permission);
            }
        }
        foreach ($data['additional'] as $permission) {
            if (!$group->hasPermission($permission)) {
                $group->addPermission($permission);
            }
        }
        $this->usrm->saveGroup($group);
        $entity = $this->read($group->getID());
        $this->version($entity, 1, true);
        return $entity;
    }
    public function delete(mixed $id): void
    {
        throw new \Exception('Not allowed', 400);
    }
}
