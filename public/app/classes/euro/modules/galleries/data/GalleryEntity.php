<?php

declare(strict_types=1);

namespace euro\modules\galleries\data;

use vakata\collection\Collection;
use vakata\database\schema\Entity;
use vakata\files\File;

class GalleryEntity extends Entity
{
    public function getImage(): ?File
    {
        $images = $this->relatedQuery('gallery_images')
            ->sort('pos');

        foreach ($images as $item) {
            return ($relation = $item->relatedRow('uploads')) ?
                $relation->file :
                null;
        }

        return null;
    }
    public function getFordate(): int
    {
        return strtotime($this->fordate) ?: 0;
    }
    public function getUrl(): string
    {
        return (string) $this->gallery;
    }
    /**
     * @return Collection<int,File>
     */
    public function getImages(): Collection
    {
        /**
         * @var Collection<int,File>
         */
        return $this->relatedRows('gallery_images')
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
            return $content;
        }

        $tokens = explode(' ', $content);
        $descr = '';
        foreach ($tokens as $word) {
            if (mb_strlen($descr . ' ' . $word) >= $limit) {
                break;
            }
            $descr .= ' ' . $word;
        }

        return $descr;
    }
}
