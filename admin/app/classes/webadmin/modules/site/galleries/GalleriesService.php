<?php

declare(strict_types=1);

namespace webadmin\modules\site\galleries;

use webadmin\modules\common\crud\CRUDServiceVersionedInterface;
use webadmin\modules\common\crud\CRUDServiceVersionTrait;
use webadmin\modules\site\crud\CRUDService;
use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;

class GalleriesService extends CRUDService implements CRUDServiceVersionedInterface
{
    use CRUDServiceVersionTrait;

    /**
     * @return TableQueryMapped<Entity>
     */
    protected function repository(): TableQueryMapped
    {
        return parent::repository()->with('tags');
    }
    public function listDefaults(): array
    {
        $params = parent::listDefaults();
        $params['o'] = 'fordate';
        $params['d'] = '1';
        return $params;
    }
    public function tags(): array
    {
        return $this->db->rows("SELECT tag, name FROM tags")->toArray('tag', 'name');
    }
    public function read(mixed $id): Entity
    {
        $entity = parent::read($id);
        $entity->_tags = [];
        foreach ($entity->tags as $tag) {
            $entity->_tags[] = $tag->tag;
        }
        $entity->images = [];
        /** @psalm-suppress all */
        foreach ($entity->gallery_images(true)->sort('pos')->columns(['upload']) ?? [] as $file) {
            $entity->images[] = $file->upload;
        }
        $entity->images = implode(',', $entity->images);
        return $entity;
    }
    protected function processTags(array $tags): array
    {
        foreach ($tags as $k => $tag) {
            if (!is_numeric($tag) || !$this->db->val("SELECT 1 FROM tags WHERE tag = ?", [$tag])) {
                $tags[$k] = $this->db->table('tags')->insert([ 'name' => $tag ])['tag'];
            }
        }
        return $tags;
    }
    public function insert(array $data = []): Entity
    {
        if (!isset($data['_tags']) || !is_array($data['_tags'])) {
            $data['_tags'] = [];
        }
        $data['_tags'] = $this->processTags($data['_tags']);
        $entity = parent::insert($data);
        foreach ($data['_tags'] as $tag) {
            $this->db->table('gallery_tags')->insert([ 'gallery' => $entity->gallery, 'tag' => $tag ]);
        }
        $images = array_filter(explode(',', $data['images'] ?? ''));
        $pos = 0;
        foreach ($images as $image) {
            $this->db->table('gallery_images')
                ->insert([ 'gallery' => $entity->gallery, 'upload' => $image, 'pos' => ++$pos ]);
        }
        $this->version($entity, 0, true);
        return $entity;
    }
    public function update(mixed $id, array $data = []): Entity
    {
        if (!isset($data['_tags']) || !is_array($data['_tags'])) {
            $data['_tags'] = [];
        }
        $data['_tags'] = $this->processTags($data['_tags']);
        $entity = parent::update($id, $data);
        $this->db->table('gallery_tags')->filter("gallery", $entity->gallery)->delete();
        foreach ($data['_tags'] as $tag) {
            $this->db->table('gallery_tags')->insert([ 'gallery' => $entity->gallery, 'tag' => $tag ]);
        }
        $images = array_filter(explode(',', $data['images'] ?? ''));
        $this->db->table('gallery_images')->filter("gallery", $entity->gallery)->delete();
        $pos = 0;
        foreach ($images as $image) {
            $this->db->table('gallery_images')
                ->insert([ 'gallery' => $entity->gallery, 'upload' => $image, 'pos' => ++$pos ]);
        }
        $this->version($entity, 1, true);
        return $entity;
    }
    public function delete(mixed $id): void
    {
        $entity = parent::read($id);
        $this->db->table('gallery_tags')->filter("gallery", $entity->gallery)->delete();
        $this->db->table('gallery_images')->filter("gallery", $entity->gallery)->delete();
        parent::delete($id);
    }
    public function getLanguages(): array
    {
        return $this->user->languages;
    }
}
