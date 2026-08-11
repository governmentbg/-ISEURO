<?php

declare(strict_types=1);

namespace euro\modules\administration\uploads;

use vakata\http\Request as Request;
use vakata\http\Response as Response;
use League\Plates\Engine as Views;
use vakata\config\Config;
use vakata\intl\Intl;
use webadmin\modules\administration\uploads\UploadsController as WebadminUploadsController;

class UploadsController extends WebadminUploadsController
{
    private UploadsService $service;

    public function __construct(
        Request $request,
        Response $response,
        Views $views,
        UploadsService $service,
        Intl $intl,
        Config $config
    ) {
        parent::__construct($request, $response, $views, $service, $intl, $config);
        $this->service = $service;
    }
}
