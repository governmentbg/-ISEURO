<?php

declare(strict_types=1);

namespace euro\modules\events\data;

use vakata\collection\Collection;
use vakata\database\schema\Entity;
use vakata\files\File;

class EventEntity extends Entity
{
    public function getStartDate(): ?int
    {
        return $this->start_date !== null ?
            (strtotime($this->start_date) ?: null) :
            null;
    }
    public function getEndDate(): ?int
    {
        return $this->end_date !== null ?
            (strtotime($this->end_date) ?: null) :
            null;
    }
    public function getUrl(): string
    {
        return (string) $this->event;
    }
    public function getPlace(): string
    {
        return implode(
            ', ',
            array_filter(
                [ date('h:i', $this->getStartDate()), $this->address ]
            )
        );
    }
    /**
     * @return Collection<int,File>
     */
    public function getDocuments(): Collection
    {
        /**
         * @var Collection<int,File>
         */
        return $this->relatedRows('event_files')
            ->map(function (Entity $item): ?File {
                return ($relation = $item->relatedRow('uploads')) ?
                    $relation->file :
                    null;
            })
            ->filter();
    }
    /**
     * @return Collection<int,File>
     */
    public function getImages(): Collection
    {
        /**
         * @var Collection<int,File>
         */
        return $this->relatedRows('event_images')
            ->map(function (Entity $item): ?File {
                return ($relation = $item->relatedRow('uploads')) ?
                    $relation->file :
                    null;
            })
            ->filter();
    }
}
