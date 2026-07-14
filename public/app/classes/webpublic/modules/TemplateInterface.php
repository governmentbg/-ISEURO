<?php

declare(strict_types=1);

namespace webpublic\modules;

use vakata\http\Request;
use vakata\http\Response;
use webpublic\components\Page;

interface TemplateInterface
{
    /**
     * @param Request $req
     * @param Page $page
     * @param array<string,array<\webpublic\modules\WidgetInterface>> $widgets
     * @return Response
     */
    public function process(Request $req, Page $page, array $widgets = []): Response;
}
