<?php

declare(strict_types=1);

namespace euro;

use webadmin\Jobs as WebadminJobs;

class Jobs extends WebadminJobs
{
    public function __construct(App $app)
    {
        $this->app = $app;
        $this->cnf = $app->config();
    }
}