<?php

declare(strict_types=1);

namespace euro\modules\news\data;

use vakata\collection\Collection;
use vakata\database\schema\Entity;
use vakata\files\File;

class NewsEntity extends Entity
{
    public function getImage(): ?File
    {
        return $this->image && ($relation = $this->relatedRow('uploads')) ?
            $relation->file :
            null;
    }
    public function getFordate(): int
    {
        return strtotime($this->fordate) ?: 0;
    }
    public function getUrl(): string
    {
        return $this->news . '-' . $this->slug;
    }
    /**
     * @return Collection<int,File>
     */
    public function getImages(): Collection
    {
        /**
         * @var Collection<int,File>
         */
        return $this->relatedRows('news_images')
            ->map(function (Entity $item): ?File {
                return ($relation = $item->relatedRow('uploads')) ?
                    $relation->file :
                    null;
            })
            ->filter();
    }
    public function getDescription(int $limit = 150): string
    {
        $content = strip_tags($this->content);

        if (mb_strlen($content) < $limit) {
            return html_entity_decode($content);
        }

        $tokens = explode(' ', $content);
        $descr = '';
        foreach ($tokens as $word) {
            if (mb_strlen($descr . ' ' . $word) >= $limit) {
                break;
            }
            $descr .= ' ' . $word;
        }

        return html_entity_decode($descr);
    }
    /**
     * @return Collection<int,File>
     */
    public function getDocuments(): Collection
    {
        /**
         * @var Collection<int,File>
         */
        return $this->relatedRows('news_documents')
            ->map(function (Entity $item): ?File {
                return ($relation = $item->relatedRow('uploads')) ?
                    $relation->file :
                    null;
            })
            ->filter();
    }
}
