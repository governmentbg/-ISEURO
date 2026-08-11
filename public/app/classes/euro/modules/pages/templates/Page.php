<?php

declare(strict_types=1);

namespace euro\modules\pages\templates;

use League\Plates\Engine;
use vakata\http\Request;
use webpublic\components\Page as cPage;
use vakata\http\Response;
use webpublic\modules\TemplateInterface;

class Page implements TemplateInterface
{
    /**
     * @param Engine $views
     * @param array<string,mixed> $params
     */
    public function __construct(
        protected Engine $views,
        protected array $params = []
    ) {
        if (!$views->getFolders()->exists('pages')) {
            $views->addFolder('pages', __DIR__ . '/../views');
        }
    }
    public function process(Request $req, cPage $page, array $widgets = []): Response
    {
        return new Response(
            200,
            $this->views->render(
                'pages::templates/page',
                [
                    'page'      => $page,
                    'widgets'   => $widgets,
                    'content'   => $this->params['content'] ?? ''
                ]
            )
        );
    }
}
