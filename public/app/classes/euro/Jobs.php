<?php

declare(strict_types=1);

namespace euro;

use webpublic\Jobs as WebpublicJobs;

class Jobs extends WebpublicJobs
{
    public function __construct(App $app)
    {
        $this->app = $app;
        $this->cnf = $app->config();
    }
}
