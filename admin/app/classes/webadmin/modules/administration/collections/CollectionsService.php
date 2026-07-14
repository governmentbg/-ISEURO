<?php

declare(strict_types=1);

namespace webadmin\modules\administration\collections;

use webadmin\modules\common\crud\CRUDService;
use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;

class CollectionsService extends CRUDService
{
    /**
     * @return TableQueryMapped<Entity>
     */
    protected function repository(): TableQueryMapped
    {
        $repository = parent::repository();
        if (!$this->user->hasPermission('collections/master')) {
            $repository->filter('owner', $this->user->getID());
        }
        return $repository;
    }
    public function read(mixed $id): Entity
    {
        $entity = parent::read($id);
        $entity->g = $this->db->rows(
            "SELECT grp, rw FROM collection_groups WHERE collection = ?",
            [$entity->collection]
        )
        ->toArray('grp', 'rw');
        $entity->r = [];
        $entity->w = [];
        foreach ($entity->g as $grp => $rw) {
            if ($rw == 2) {
                $entity->w[] = $grp;
            }
            if ($rw == 1) {
                $entity->r[] = $grp;
            }
        }
        return $entity;
    }
    /**
     * @param array<string,mixed> $data
     * @return Entity
     */
    public function insert(array $data = []): Entity
    {
        $data['owner'] = $this->user->getID();
        $entity = parent::insert($data);
        $g = [];
        foreach ($data['r'] ?? [] as $i) {
            $g[$i] = 1;
        }
        foreach ($data['w'] ?? [] as $i) {
            $g[$i] = 2;
        }
        $groups = $this->groups();
        foreach ($g as $i => $rw) {
            if (isset($groups[$i])) {
                $this->db->query(
                    "INSERT INTO collection_groups (collection, grp, rw) VALUES (??)",
                    [ $entity->collection, $i, $rw ]
                );
            }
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
        $data['owner'] = $entity->owner;
        parent::update($id, $data);
        $entity = $this->read($id);
        $g = [];
        if (!$data['r']) {
            $data['r'] = [];
        }
        if (!$data['w']) {
            $data['w'] = [];
        }
        foreach ($data['r'] as $i) {
            $g[(int)$i] = 1;
        }
        foreach ($data['w'] as $i) {
            $g[(int)$i] = 2;
        }

        $groups = $this->groups();
        foreach (array_keys($entity->g) as $i) {
            /** @psalm-suppress InvalidArrayOffset */
            if (isset($groups[$i])) {
                /** @psalm-suppress InvalidArrayOffset */
                if (!isset($g[$i])) {
                    $this->db->query(
                        "DELETE FROM collection_groups WHERE collection = ? AND grp = ?",
                        [ $entity->collection, $i ]
                    );
                } else {
                    $this->db->query(
                        "UPDATE collection_groups SET rw = ? WHERE collection = ? AND grp = ?",
                        [ $g[$i], $entity->collection, $i ]
                    );
                }
            }
        }
        foreach ($g as $i => $rw) {
            if (isset($groups[$i]) && !isset($entity->g[$i])) {
                $this->db->query(
                    "INSERT INTO collection_groups (collection, grp, rw) VALUES (??)",
                    [ $entity->collection, $i, $rw ]
                );
            }
        }
        return $entity;
    }
    public function delete(mixed $id): void
    {
        $entity = $this->read($id);
        $this->db->query("DELETE FROM upload_collections WHERE collection = ?", $entity->collection);
        $this->db->query("DELETE FROM collection_groups WHERE collection = ?", $entity->collection);
        parent::delete($id);
    }
    /**
     * @return array<int,string>
     */
    public function groups(): array
    {
        $grps = array_keys($this->user->getGroups());
        $grps[] = 0;
        $temp = $this->user->hasPermission('collections/master') ?
            $this->db->rows("SELECT grp, name FROM grps ORDER BY name") :
            $this->db->rows("SELECT grp, name FROM grps WHERE grp IN(??) ORDER BY name", [$grps]);
        return $temp
            ->toArray('grp', 'name');
    }
}
