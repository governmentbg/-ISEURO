<?php

declare(strict_types=1);

namespace webadmin\modules\site\news;

use webadmin\modules\common\crud\CRUDServiceVersionedInterface;
use webadmin\modules\common\crud\CRUDServiceVersionTrait;
use webadmin\modules\site\crud\CRUDService;
use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;

class NewsService extends CRUDService implements CRUDServiceVersionedInterface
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
        $entity->_related = [];
        foreach ($entity->news_2 as $news) {
            $entity->_related[] = $news->news;
        }
        $entity->positions = [];
        // $entity->positions[] = [
        //     'position' => '1',
        //     'department' => 'asdf'
        // ];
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
        if (!isset($data['_related']) || !is_array($data['_related'])) {
            $data['_related'] = [];
        }
        if (!isset($data['image']) || !(int)$data['image']) {
            $data['image'] = null;
        }
        $data['_tags'] = $this->processTags($data['_tags']);
        // $data['positions'] = json_decode($data['positions'], true);
        $entity = parent::insert($data);
        foreach ($data['_tags'] as $k => $tag) {
            $this->db->table('news_tags')->insert([ 'news' => $entity->news, 'tag' => $tag ]);
        }
        foreach ($data['_related'] as $k => $news) {
            $this->db->table('news_related')->insert([ 'news' => $entity->news, 'related' => $news ]);
            $this->db->table('news_related')->insert([ 'news' => $news, 'related' => $entity->news ]);
        }
        $this->version($entity, 0, true);
        return $entity;
    }
    public function update(mixed $id, array $data = []): Entity
    {
        if (!isset($data['_tags']) || !is_array($data['_tags'])) {
            $data['_tags'] = [];
        }
        if (!isset($data['_related']) || !is_array($data['_related'])) {
            $data['_related'] = [];
        }
        $data['_tags'] = $this->processTags($data['_tags']);
        if (!isset($data['image']) || !(int)$data['image']) {
            $data['image'] = null;
        }
        $entity = parent::update($id, $data);
        $this->db->table('news_tags')->filter("news", $entity->news)->delete();
        foreach ($data['_tags'] as $k => $tag) {
            $this->db->table('news_tags')->insert([ 'news' => $entity->news, 'tag' => $tag ]);
        }
        $this->db->table('news_related')->any([["news", $entity->news], ["related", $entity->news]])->delete();
        foreach ($data['_related'] as $k => $news) {
            $this->db->table('news_related')->insert([ 'news' => $entity->news, 'related' => $news ]);
            $this->db->table('news_related')->insert([ 'news' => $news, 'related' => $entity->news ]);
        }
        $this->version($entity, 1, true);
        return $entity;
    }
    public function delete(mixed $id): void
    {
        $entity = parent::read($id);
        $this->db->table('news_tags')->filter("news", $entity->news)->delete();
        $this->db->table('news_related')->any([["news", $entity->news], ["related", $entity->news]])->delete();
        parent::delete($id);
    }
    public function getLanguages(): array
    {
        return $this->user->languages;
    }

    // public function getValidator(bool $isCreate = false): \vakata\validation\Validator
    // {
    //     $validator = parent::getValidator($isCreate);
    //     $validator
    //         ->condition(
    //             (new \vakata\validation\Validator())
    //                 ->required('lang')
    //                     ->equals('2')
    //         )
    //         ->required('title')
    //             ->equals('asdf', 'should be asdf')
    //         ->condition(
    //             (new \vakata\validation\Validator())
    //                 ->required('.position')
    //                     ->equals('1')
    //         )
    //         ->required('positions.*.department');
    //     return $validator;
    // }
    public function userOrganizations(): array
    {
        return $this->user->organization;
    }
}
