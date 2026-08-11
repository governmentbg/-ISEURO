<?php

declare(strict_types=1);

namespace euro\modules\site\news;

use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;
use webadmin\modules\site\news\NewsService as WebadminNewsService;

class NewsService extends WebadminNewsService
{
    protected function repository(): TableQueryMapped
    {
        return parent::repository()
            ->with('uploads');
    }
    public function read(mixed $id): Entity
    {
        $entity = parent::read($id);

        $entity->images = [];
        foreach ($entity->news_images(true)->sort('pos')->columns(['upload']) as $file) {
            $entity->images[] = $file->upload;
        }
        $entity->images = implode(',', $entity->images);

        $entity->documents = [];
        foreach ($entity->news_documents(true)->sort('pos')->columns(['upload']) as $file) {
            $entity->documents[] = $file->upload;
        }
        $entity->documents = implode(',', $entity->documents);

        return $entity;
    }
    public function insert(array $data = []): Entity
    {
        $entity = parent::insert($data);

        $images = array_filter(explode(',', $data['images'] ?? ''));
        $pos = 0;
        foreach ($images as $image) {
            $this->db->table('news_images')
                ->insert([ 'news' => $entity->news, 'upload' => $image, 'pos' => ++$pos ]);
        }

        $documents = array_filter(explode(',', $data['documents'] ?? ''));
        $pos = 0;
        foreach ($documents as $document) {
            $this->db->table('news_documents')
                ->insert([ 'news' => $entity->news, 'upload' => $document, 'pos' => ++$pos ]);
        }

        $this->version($entity, 0, true);

        return $entity;
    }
    public function update(mixed $id, array $data = []): Entity
    {
        $entity = parent::update($id, $data);

        $images = array_filter(explode(',', $data['images'] ?? ''));
        $this->db->table('news_images')->filter("news", $entity->news)->delete();
        $pos = 0;
        foreach ($images as $image) {
            $this->db->table('news_images')
                ->insert([ 'news' => $entity->news, 'upload' => $image, 'pos' => ++$pos ]);
        }

        $this->db->table('news_documents')->filter("news", $entity->news)->delete();
        $documents = array_filter(explode(',', $data['documents'] ?? ''));
        $pos = 0;
        foreach ($documents as $document) {
            $this->db->table('news_documents')
                ->insert([ 'news' => $entity->news, 'upload' => $document, 'pos' => ++$pos ]);
        }

        $this->version($entity, 1, true);

        return $entity;
    }
    public function delete(mixed $id): void
    {
        $entity = parent::read($id);

        $this->db->table('news_images')->filter("news", $entity->news)->delete();
        $this->db->table('news_documents')->filter("news", $entity->news)->delete();

        parent::delete($id);
    }
}
