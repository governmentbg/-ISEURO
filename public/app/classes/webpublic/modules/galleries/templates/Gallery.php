<?php

declare(strict_types=1);

namespace webpublic\modules\galleries\templates;

use League\Plates\Engine;
use vakata\http\Request;
use webpublic\components\Page;
use vakata\http\Response;
use webpublic\modules\galleries\data\GalleriesService;
use webpublic\modules\TemplateInterface;

class Gallery implements TemplateInterface
{
    /**
     * @param GalleriesService $service
     * @param Engine $views
     * @param array<string,mixed> $params
     */
    public function __construct(
        protected GalleriesService $service,
        protected Engine $views,
        protected array $params = []
    ) {
        if (!$views->getFolders()->exists('galleries')) {
            $views->addFolder('galleries', __DIR__ . '/../views');
        }
    }
    public function process(Request $req, Page $page, array $widgets = []): Response
    {
        $p = max(1, $req->getQuery('p', 1, 'int'));
        $l = (int)($this->params['perpage'] ?? 10);
        $listing = $this->service->listing((int)($this->params['tags'] ?? 0), $p, $l);
        return new Response(
            200,
            $this->views->render(
                'galleries::templates/galleries',
                [
                    'page' => $page,
                    'widgets' => $widgets,
                    'galleries' => $listing,
                    'c' => $listing->count(),
                    'p' => $p,
                    'l' => $l
                ]
            )
        );
    }
}
