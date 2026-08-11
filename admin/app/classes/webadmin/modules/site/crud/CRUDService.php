<?php

declare(strict_types=1);

namespace webadmin\modules\site\crud;

use webadmin\modules\common\crud\CRUDException;
use webadmin\modules\common\crud\CRUDService as CoreCRUDService;
use webadmin\modules\common\crud\CRUDServiceInterface;
use webadmin\modules\common\crud\CRUDServiceVersionedInterface;
use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;

abstract class CRUDService extends CoreCRUDService implements CRUDServiceInterface
{
    /**
     * @return TableQueryMapped<Entity>
     */
    protected function repository(): TableQueryMapped
    {
        $repository = parent::repository();
        $this->filterByUserGroup($repository);
        $this->filterByUserOrganization($repository);
        $this->filterByUserLanguage($repository);
        $this->filterByUserSite($repository);
        return $repository;
    }
    /**
     * @param TableQueryMapped<Entity> $repository
     * @return void
     */
    protected function filterByUserGroup(TableQueryMapped $repository): void
    {
        if (in_array('grp', $this->getFieldsNames())) {
            $repository->filter('grp', array_merge(['' => 0], array_keys($this->user->getGroups())));
        }
    }
    /**
     * @param TableQueryMapped<Entity> $repository
     * @return void
     */
    protected function filterByUserOrganization(TableQueryMapped $repository): void
    {
        if (in_array('org', $this->getFieldsNames())) {
            $repository->where(
                'EXISTS (SELECT 1 FROM user_organizations WHERE usr = ? AND org = ' . $this->module . '.org) ',
                [ $this->user->getID() ]
            );
        }
    }
    /**
     * @param TableQueryMapped<Entity> $repository
     * @return void
     */
    protected function filterByUserLanguage(TableQueryMapped $repository): void
    {
        if (in_array('lang', $this->getFieldsNames())) {
            $repository->filter('lang', array_merge(['' => 0], array_keys($this->user->languages)));
        }
    }
    /**
     * @param TableQueryMapped<Entity> $repository
     * @return void
     */
    protected function filterByUserSite(TableQueryMapped $repository): void
    {
        if (in_array('site', $this->getFieldsNames())) {
            $repository->filter('site', $this->user->site);
        }
    }

    public function canUpdate(Entity $entity): bool
    {
        return (
            !in_array('_status', $this->getFieldsNames()) ||
            $entity->_status !== 'published' ||
            $this->user->hasPermission($this->module . '/publish') ||
            $this->user->hasPermission($this->module . '/publish_own')
        );
    }
    public function canPublish(?Entity $entity = null): bool
    {
        return (
            !in_array('_status', $this->getFieldsNames()) ||
            $this->user->hasPermission($this->module . '/publish_own') ||
            (
                (
                    !in_array('usr', $this->getFieldsNames()) ||
                    ($entity && (string)$entity->usr !== $this->user->getID())
                ) &&
                $this->user->hasPermission($this->module . '/publish')
            )
        );
    }

    public function insert(array $data = []): Entity
    {
        $temp = $this->repository()->create();
        if (!($temp instanceof Entity)) {
            throw new CRUDException("Can not create");
        }
        if (
            in_array('grp', $this->getFieldsNames()) &&
            isset($data['grp']) && !$this->user->inGroup($data['grp'])
        ) {
            throw new CRUDException('Invalid group');
        }
        if (
            in_array('_status', $this->getFieldsNames()) &&
            $data['_status'] === 'published' &&
            !$this->canPublish($temp)
        ) {
            throw new CRUDException('Can not publish');
        }
        $entity = parent::insert($data);
        if ($this instanceof CRUDServiceVersionedInterface) {
            $this->version($entity, 0);
        }
        return $entity;
    }
    public function update(mixed $id, array $data = []): Entity
    {
        $temp = $this->read($id);
        if (!$this->canUpdate($temp)) {
            throw new CRUDException('Can not update');
        }
        if (
            in_array('grp', $this->getFieldsNames()) &&
            isset($data['grp']) && !$this->user->inGroup($data['grp'])
        ) {
            throw new CRUDException('Invalid group');
        }
        if (
            in_array('_status', $this->getFieldsNames()) &&
            $temp->status !== 'published' &&
            $data['_status'] === 'published' &&
            !$this->canPublish($temp)
        ) {
            throw new CRUDException('Can not publish');
        }
        $entity = parent::update($id, $data);
        if ($this instanceof CRUDServiceVersionedInterface) {
            $this->version($entity, 1);
        }
        return $entity;
    }
    public function patch(mixed $id, array $data = []): Entity
    {
        $entity = $this->read($id);
        foreach ($this->getFieldsNames() as $field) {
            if (!isset($data[$field])) {
                $data[$field] = $entity->{$field};
            }
        }
        if (!$this->canUpdate($entity)) {
            throw new CRUDException('Can not update');
        }
        if (
            in_array('grp', $this->getFieldsNames()) &&
            isset($data['grp']) && !$this->user->inGroup($data['grp'])
        ) {
            throw new CRUDException('Invalid group');
        }
        if (
            in_array('_status', $this->getFieldsNames()) &&
            $entity->status !== 'published' &&
            isset($data['_status']) &&
            $data['_status'] === 'published' &&
            !$this->canPublish($entity)
        ) {
            throw new CRUDException('Can not publish');
        }
        $entity = parent::patch($id, $data);
        if ($this instanceof CRUDServiceVersionedInterface) {
            $this->version($entity, 1);
        }
        return $entity;
    }
    public function delete(mixed $id): void
    {
        $entity = $this->read($id);
        parent::delete($id);
        if ($this instanceof CRUDServiceVersionedInterface) {
            $this->version($entity, 2);
        }
    }
    protected function populate(Entity $entity, array $data = [], bool $isCreate = false): Entity
    {
        $columns = $this->getFieldsNames();
        if (in_array('_created', $columns)) {
            if ($isCreate) {
                $data['_created'] = date('Y-m-d H:i:s');
            } else {
                $data['_created'] = $entity->_created;
            }
        }
        if (in_array('_updated', $columns)) {
            $data['_updated'] = date('Y-m-d H:i:s');
        }
        if (in_array('usr', $columns)) {
            if ($isCreate) {
                $data['usr'] = $this->user->getID();
            } else {
                $data['usr'] = $entity->usr;
            }
        }
        if (in_array('grp', $columns)) {
            if (!isset($data['grp'])) {
                $data['grp'] = $this->user->getPrimaryGroup()?->getID();
            }
        }
        if (in_array('org', $columns)) {
            $org = array_keys($this->user->organization);
            if (!count($org)) {
                $data['org'] = null;
            } elseif (count($org) === 1) {
                $data['org'] = $org[0];
            } else {
                if (!isset($data['org']) || !in_array($data['org'], $org)) {
                    throw new CRUDException('Invalid organization level');
                }
            }
        }
        if (in_array('site', $columns)) {
            if ($isCreate) {
                $data['site'] = $this->user->site;
            } else {
                $data['site'] = $entity->site;
            }
        }
        return parent::populate($entity, $data, $isCreate);
    }
}
