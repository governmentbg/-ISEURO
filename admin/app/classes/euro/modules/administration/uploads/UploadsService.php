<?php

declare(strict_types=1);

namespace euro\modules\administration\uploads;

use vakata\database\DBException;
use vakata\database\schema\TableQueryMapped;
use webadmin\modules\administration\uploads\UploadsService as WebadminUploadsService;

class UploadsService extends WebadminUploadsService
{
    /**
     * @param string $q
     * @param TableQueryMapped<Entity> $repository
     * @return void
     */
    protected function search(string $q, TableQueryMapped $repository): void
    {
        try {
            $sql = [ 'uploads.name ILIKE ?' ];
            $par = [ '%' . str_replace(['%', '_'], ['\\%','\\_'], $q) . '%' ];
            $repository->where("(" . implode(" OR ", $sql) . ")", $par);
        } catch (DBException $ignore) {
        }
    }
}
