<?php

declare(strict_types=1);

namespace euro\modules\videos\data;

use vakata\database\schema\Entity;
use vakata\files\File;

class VideoEntity extends Entity
{
    public function getFordate(): int
    {
        return strtotime($this->fordate) ?: 0;
    }
    public function getUrl(): string
    {
        return (string) $this->video;
    }
    public function getThumbnail(): ?string
    {
        $matches = [];
        preg_match(
            '%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i',
            $this->video_url,
            $matches
        );

        return count($matches) ?
            'https://img.youtube.com/vi/' . $matches[1] . '/mqdefault.jpg' :
            null;
    }
    public function getVideoFile(): ?File
    {
        return $this->file && ($relation = $this->relatedRow('uploads')) ?
            $relation->file :
            null;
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
    public function getPoster(): ?File
    {
        return ($relation = $this->relatedRow('uploads_2')) ?
            $relation->file :
            null;
    }
}
