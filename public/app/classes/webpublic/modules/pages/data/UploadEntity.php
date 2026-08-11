<?php

declare(strict_types=1);

namespace webpublic\modules\pages\data;

use vakata\database\schema\Entity;
use vakata\files\File;

class UploadEntity extends Entity
{
    public ?File $file = null;
}
