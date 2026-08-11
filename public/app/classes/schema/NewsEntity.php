<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;
use vakata\files\File;

/**
 * @property int $news
 * @property int $lang
 * @property string $fordate
 * @property string $title
 * @property ?int $image
 * @property string $content
 * @property int $hidden
 * @property ?int $usr
 * @property ?int $org
 * @property ?int $grp
 * @property string $visible_beg
 * @property ?string $visible_end
 * @property string $_created
 * @property string $_updated
 * @property string $_status
 * @property ?int $site
 * @property \vakata\collection\Collection<int,NewsEntity> $news_2
 * @property \vakata\collection\Collection<int,NewsEntity> $news_3
 * @property \vakata\collection\Collection<int,TagsEntity> $tags
 * @property ?GrpsEntity $grps
 * @property ?LanguagesEntity $languages
 * @property ?OrganizationEntity $organization
 * @property ?UsersEntity $users
 * @property ?UploadsEntity $uploads
 * @property ?SitesEntity $sites
 */
class NewsEntity extends Entity
{
    public function file(): ?File
    {
        return $this->uploads?->file();
    }
}
