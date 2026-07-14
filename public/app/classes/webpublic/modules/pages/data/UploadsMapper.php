<?php

declare(strict_types=1);

namespace webpublic\modules\pages\data;

use vakata\database\DBInterface;
use vakata\database\schema\Mapper;
use vakata\database\schema\MapperInterface;
use vakata\files\FileStorageInterface;

/**
 * @extends Mapper<UploadEntity>
 * @implements MapperInterface<UploadEntity>
 */
class UploadsMapper extends Mapper implements MapperInterface
{
    protected FileStorageInterface $files;

    public function __construct(DBInterface $db, FileStorageInterface $files)
    {
        parent::__construct($db, $db->definition('uploads'), UploadEntity::class);
        $this->files = $files;
    }
    /**
     * @param array<string,mixed> $data
     * @param array<string,callable> $lazy
     * @param array<string,callable> $relations
     * @return UploadEntity
     */
    protected function instance(array $data = [], array $lazy = [], array $relations = []): UploadEntity
    {
        return new UploadEntity($data, $lazy, $relations);
    }
    /**
     * @param array<string,mixed> $data
     * @param boolean $empty
     * @return UploadEntity
     */
    public function entity(array $data, bool $empty = false): UploadEntity
    {
        $entity = parent::entity($data, $empty);
        if ($entity->id) {
            try {
                $entity->file = $this->files->get((string)$entity->id);
            } catch (\Exception $ignore) {
            }
        }
        return $entity;
    }
}
