<?php

declare(strict_types=1);

namespace euro\modules\site\events;

use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;
use webadmin\modules\common\crud\CRUDException;
use webadmin\modules\common\crud\CRUDServiceVersionedInterface;
use webadmin\modules\common\crud\CRUDServiceVersionTrait;
use webadmin\modules\site\crud\CRUDService;

class EventsService extends CRUDService implements CRUDServiceVersionedInterface
{
    use CRUDServiceVersionTrait;

    protected function repository(): TableQueryMapped
    {
        return parent::repository()->with('tags');
    }
    public function listDefaults(): array
    {
        $params = parent::listDefaults();
        $params['o'] = 'start_date';
        $params['d'] = '1';

        return $params;
    }
    public function getLanguages(): array
    {
        return $this->user->languages;
    }
    public function read(mixed $id): Entity
    {
        $entity = parent::read($id);

        $entity->_tags = [];
        foreach ($entity->tags as $tag) {
            $entity->_tags[] = $tag->tag;
        }

        $entity->files = [];
        foreach ($entity->event_files(true)->sort('pos')->columns(['file']) as $file) {
            $entity->files[] = $file->file;
        }
        $entity->files = implode(',', $entity->files);

        $entity->images = [];
        foreach ($entity->event_images(true)->sort('pos')->columns(['upload']) as $file) {
            $entity->images[] = $file->upload;
        }
        $entity->images = implode(',', $entity->images);

        return $entity;
    }
    public function tags(): array
    {
        return $this->db->rows("SELECT tag, name FROM tags")->toArray('tag', 'name');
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
        $matches = [];
        if (
            isset($data['video_url']) &&
            strlen($data['video_url']) &&
            !preg_match(
                '%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i',
                $data['video_url'],
                $matches
            )
        ) {
            throw new CRUDException('events.errors.video_url.invalid');
        }
        if (
            !isset($data['coordinates']) ||
            !(strlen($data['coordinates']))
            /* || !json_validate($data['coordinates'])*/)
        {
            $data['coordinates'] = null;
        }
        $entity = parent::insert($data);

        if (!isset($data['_tags']) || !is_array($data['_tags'])) {
            $data['_tags'] = [];
        }
        $data['_tags'] = $this->processTags($data['_tags']);
        foreach ($data['_tags'] as $tag) {
            $this->db->table('event_tags')->insert([ 'event' => $entity->event, 'tag' => $tag ]);
        }

        $files = array_filter(explode(',', $data['files'] ?? ''));
        $pos = 0;
        foreach ($files as $file) {
            $this->db->table('event_files')
                ->insert([ 'event' => $entity->event, 'file' => $file, 'pos' => ++$pos ]);
        }

        $images = array_filter(explode(',', $data['images'] ?? ''));
        $pos = 0;
        foreach ($images as $image) {
            $this->db->table('event_images')
                ->insert([ 'event' => $entity->event, 'upload' => $image, 'pos' => ++$pos ]);
        }

        $this->version($entity, 0, true);

        return $entity;
    }
    public function update(mixed $id, array $data = []): Entity
    {
        $matches = [];
        if (
            isset($data['video_url']) &&
            strlen($data['video_url']) &&
            !preg_match(
                '%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i',
                $data['video_url'],
                $matches
            )
        ) {
            throw new CRUDException('events.errors.video_url.invalid');
        }
        if (
            !isset($data['coordinates']) ||
            !(strlen($data['coordinates']))
            /* || !json_validate($data['coordinates'])*/)
        {
            $data['coordinates'] = null;
        }

        $entity = parent::update($id, $data);

        if (!isset($data['_tags']) || !is_array($data['_tags'])) {
            $data['_tags'] = [];
        }
        $data['_tags'] = $this->processTags($data['_tags']);
        $this->db->table('event_tags')->filter("event", $entity->event)->delete();
        foreach ($data['_tags'] as $tag) {
            $this->db->table('event_tags')->insert([ 'event' => $entity->event, 'tag' => $tag ]);
        }

        $files = array_filter(explode(',', $data['files'] ?? ''));
        $this->db->table('event_files')->filter("event", $entity->event)->delete();
        $pos = 0;
        foreach ($files as $file) {
            $this->db->table('event_files')
                ->insert([ 'event' => $entity->event, 'file' => $file, 'pos' => ++$pos ]);
        }

        $this->db->table('event_images')->filter("event", $entity->event)->delete();
        $images = array_filter(explode(',', $data['images'] ?? ''));
        $pos = 0;
        foreach ($images as $image) {
            $this->db->table('event_images')
                ->insert([ 'event' => $entity->event, 'upload' => $image, 'pos' => ++$pos ]);
        }

        $this->version($entity, 1, true);

        return $entity;
    }
    public function delete(mixed $id): void
    {
        $entity = parent::read($id);
        $this->db->table('event_files')->filter("event", $entity->event)->delete();
        $this->db->table('event_tags')->filter("event", $entity->event)->delete();
        $this->db->table('event_images')->filter("event", $entity->event)->delete();

        parent::delete($id);
    }
}