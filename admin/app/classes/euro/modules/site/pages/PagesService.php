<?php

declare(strict_types=1);

namespace euro\modules\site\pages;

use euro\Jobs;
use vakata\database\DBInterface;
use vakata\user\User;
use vakata\user\UserManagementInterface;
use vakata\phptree\Tree;
use vakata\phptree\Node;
use vakata\collection\Collection;
use vakata\intl\Intl;
use webadmin\modules\site\pages\PagesService as PagesPagesService;

class PagesService extends PagesPagesService
{
    public function __construct(DBInterface $db, User $user, UserManagementInterface $usrm, Jobs $jobs)
    {
        parent::__construct($db, $user, $usrm, $jobs);
    }
}