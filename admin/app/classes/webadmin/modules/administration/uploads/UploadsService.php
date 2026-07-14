<?php

declare(strict_types=1);

namespace webadmin\modules\administration\uploads;

use webadmin\modules\common\crud\CRUDException;
use webadmin\modules\common\crud\CRUDService;
use vakata\config\Config;
use vakata\database\DBInterface;
use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;
use vakata\files\FileStorageInterface;
use vakata\user\User;

class UploadsService extends CRUDService
{
    protected FileStorageInterface $files;
    protected string $tmp;

    public function __construct(DBInterface $db, User $user, FileStorageInterface $files, Config $config)
    {
        parent::__construct($db, $user, 'uploads');
        $this->files = $files;
        $this->tmp = $config->get('STORAGE_TMP');
    }
    /**
     * @return TableQueryMapped<Entity>
     */
    protected function repository(): TableQueryMapped
    {
        $repository = parent::repository()
            ->with('users')
            ->with('collections');
        if (!$this->isMaster()) {
            $repository->any([
                ['users.usr', $this->user->getID()],
                ['collections.owner', $this->user->getID()],
                ['collections.collection', array_merge(['' => 0], array_keys($this->getCollections()))]
            ]);
        }
        return $repository;
    }
    /**
     * @param array<string,mixed> $options
     * @return TableQueryMapped<Entity>
     */
    public function list(array $options): TableQueryMapped
    {
        $list = parent::list($options);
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
            $list->limit($options['l'], ((int)$options['p'] - 1) * $options['l'], true);
        }
        return $list;
    }
    public function insert(array $data = []): Entity
    {
        throw new \Exception('Not allowed', 400);
    }
    public function read(mixed $id): Entity
    {
        $entity = $this->repository()->columns($this->listColumns())->find($id);
        if (!$entity) {
            throw new CRUDException('Record not found');
        }
        $entity->colls = $this->db->col(
            "SELECT collection FROM upload_collections WHERE upload = ?",
            [$entity->id]
        );
        return $entity;
    }
    public function update(mixed $id, array $data = []): Entity
    {
        if ($this->isMaster()) {
            if (isset($data['temp']) && $data['temp'] && is_file($this->tmp . '/' . $data['temp'])) {
                $file = $this->files->get((string)$id['id']);
                $data['hash'] = md5_file($this->tmp . '/' . $data['temp']);
                $data['bytesize'] = filesize($this->tmp . '/' . $data['temp']);
                $this->files->set($file, fopen($this->tmp . '/' . $data['temp'], 'r'));
                unlink($this->tmp . '/' . $data['temp']);
                if (is_file($this->tmp . '/' . $data['temp'] . '.settings')) {
                    unlink($this->tmp . '/' . $data['temp'] . '.settings');
                }
            }
            parent::update($id, $data);
        }
        $ret = $this->read($id);
        $colls = $data['colls'] ?? [];
        $writeable = $this->getCollections(true);
        foreach (array_keys($writeable) as $c) {
            if (!in_array($c, $colls) && in_array($c, $ret->colls)) {
                $this->db->query(
                    "DELETE FROM upload_collections WHERE upload = ? AND collection = ?",
                    [ $id['id'], $c ]
                );
            }
            if (in_array($c, $colls) && !in_array($c, $ret->colls)) {
                $this->db->query(
                    "INSERT INTO upload_collections (upload, collection) VALUES (?, ?)",
                    [ $id['id'], $c ]
                );
            }
        }
        // $this->db->query("DELETE FROM upload_collections WHERE upload = ?", $id['id']);
        // foreach ($data['colls'] ?? [] as $coll) {
        //     $this->db->query(
        //         "INSERT INTO upload_collections (upload, collection) VALUES (?, ?)",
        //         [ $id['id'], $coll ]
        //     );
        // }
        return $ret;
    }
    public function listColumns(): array
    {
        return array_filter(
            parent::listColumns(),
            function ($v) {
                return $v !== 'data';
            }
        );
    }
    public function listDefaults(): array
    {
        $def = parent::listDefaults();
        return array_merge($def, [ 'o' => 'uploaded', 'd' => 1 ]);
    }
    public function isMaster(): bool
    {
        return $this->user->hasPermission('uploads/master');
    }
    public function getCollections(bool $writeable = false): array
    {
        $temp = $this->isMaster() ?
            $this->db->rows(
                "SELECT c.collection, c.name, c.owner, u.name usr
                 FROM collections c
                 JOIN users u ON c.owner = u.usr
                 ORDER BY c.owner = 1 DESC, c.name"
            ) :
            $this->db->rows(
                "SELECT c.collection, c.name, c.owner, u.name usr
                 FROM collections c
                 JOIN users u ON c.owner = u.usr
                 LEFT JOIN collection_groups cg ON c.collection = cg.collection
                 WHERE c.rw > ? OR c.owner = ? OR (cg.grp IN (??) AND cg.rw > ?)
                 ORDER BY c.owner = 1 DESC, c.name",
                [
                    $writeable ? 1 : 0,
                    $this->user->getID(),
                    array_merge(['' => 0], array_keys($this->user->getGroups())),
                    $writeable ? 1 : 0,
                ]
            );
        return $temp
            ->pluckKey('collection')
            ->map(fn(array $v): string => ($v['owner'] == 1 ? '' : $v['usr'] . ': ') . $v['name'])
            ->toArray();
    }
    public function getUser(): string
    {
        return $this->user->getID();
    }
}
