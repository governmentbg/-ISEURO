<?php

declare(strict_types=1);

namespace euro\modules\site\videos;

use webadmin\modules\common\crud\CRUDServiceVersionedInterface;
use webadmin\modules\common\crud\CRUDServiceVersionTrait;
use webadmin\modules\site\crud\CRUDService;
use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;
use webadmin\modules\common\crud\CRUDException;

class VideosService extends CRUDService implements CRUDServiceVersionedInterface
{
    use CRUDServiceVersionTrait;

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

        $matches = [];
        if (
            (!isset($data['file']) || !(int) $data['file']) &&
            !preg_match(
                '%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i',
                $data['video_url'] ?? '',
                $matches
            )
        ) {
            throw new CRUDException('videos.errors.novideo');
        }
        if (!isset($data['file']) || !(int) $data['file']) {
            $data['file'] = null;
        }
        if (!isset($data['poster']) || !(int) $data['poster']) {
            $data['poster'] = null;
        }

        $entity = parent::insert($data);
        foreach ($data['_tags'] as $tag) {
            $this->db->table('video_tags')->insert([ 'video' => $entity->video, 'tag' => $tag ]);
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

        $matches = [];
        if (
            (!isset($data['file']) || !(int) $data['file']) &&
            !preg_match(
                '%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i',
                $data['video_url'] ?? '',
                $matches
            )
        ) {
            throw new CRUDException('videos.errors.novideo');
        }
        if (!isset($data['file']) || !(int) $data['file']) {
            $data['file'] = null;
        }
        if (!isset($data['poster']) || !(int) $data['poster']) {
            $data['poster'] = null;
        }

        $entity = parent::update($id, $data);
        $this->db->table('video_tags')->filter("video", $entity->video)->delete();
        foreach ($data['_tags'] as $tag) {
            $this->db->table('video_tags')->insert([ 'video' => $entity->video, 'tag' => $tag ]);
        }
        $this->version($entity, 1, true);

        return $entity;
    }
    public function delete(mixed $id): void
    {
        $entity = parent::read($id);
        $this->db->table('video_tags')->filter("video", $entity->video)->delete();

        parent::delete($id);
    }
    public function getLanguages(): array
    {
        return $this->user->languages;
    }
}
