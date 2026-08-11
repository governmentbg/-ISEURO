<?php

declare(strict_types=1);

namespace euro\modules\site\questions;

use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;
use vakata\validation\Validator;
use webadmin\modules\common\crud\CRUDException;
use webadmin\modules\common\crud\CRUDServiceVersionedInterface;
use webadmin\modules\common\crud\CRUDServiceVersionTrait;
use webadmin\modules\site\crud\CRUDService;

class QuestionsService extends CRUDService implements CRUDServiceVersionedInterface
{
    use CRUDServiceVersionTrait;

    protected function repository(): TableQueryMapped
    {
        return parent::repository()->with('tags');
    }
    public function listDefaults(): array
    {
        $params = parent::listDefaults();
        $params['o'] = '_created';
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
            throw new CRUDException('questions.errors.video_url.invalid');
        }
        if (!isset($data['image']) || !(int) $data['image']) {
            $data['image'] = null;
        }

        $entity = parent::insert($data);

        if (!isset($data['_tags']) || !is_array($data['_tags'])) {
            $data['_tags'] = [];
        }
        $data['_tags'] = $this->processTags($data['_tags']);
        foreach ($data['_tags'] as $tag) {
            $this->db->table('question_tags')->insert([ 'id' => $entity->id, 'tag' => $tag ]);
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
            throw new CRUDException('questions.errors.video_url.invalid');
        }
        if (!isset($data['image']) || !(int) $data['image']) {
            $data['image'] = null;
        }

        $entity = parent::update($id, $data);

        if (!isset($data['_tags']) || !is_array($data['_tags'])) {
            $data['_tags'] = [];
        }
        $data['_tags'] = $this->processTags($data['_tags']);
        $this->db->table('question_tags')->filter("id", $entity->id)->delete();
        foreach ($data['_tags'] as $tag) {
            $this->db->table('question_tags')->insert([ 'id' => $entity->id, 'tag' => $tag ]);
        }

        $this->version($entity, 1, true);

        return $entity;
    }
    public function delete(mixed $id): void
    {
        $entity = parent::read($id);
        $this->db->table('question_tags')->filter("id", $entity->id)->delete();

        parent::delete($id);
    }
    public function getValidator(bool $isCreate = false): Validator
    {
        $validator = parent::getValidator($isCreate);
        $validator->required('question');
        $validator->required('answer');

        return $validator;
    }
}