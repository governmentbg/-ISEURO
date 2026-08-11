<?php

declare(strict_types=1);

namespace webpublic\modules\news\templates;

use League\Plates\Engine;
use RuntimeException;
use vakata\http\Request;
use webpublic\components\Page;
use vakata\http\Response;
use webpublic\modules\news\data\NewsService;
use webpublic\modules\TemplateInterface;

class News implements TemplateInterface
{
    /**
     * @param NewsService $service
     * @param Engine $views
     * @param array<string,mixed> $params
     */
    public function __construct(
        protected NewsService $service,
        protected Engine $views,
        protected array $params = []
    ) {
        if (!$views->getFolders()->exists('news')) {
            $views->addFolder('news', __DIR__ . '/../views');
        }
    }
    public function process(Request $req, Page $page, array $widgets = []): Response
    {
        $rurl = trim($req->getUrl()->getRealPath(true), '/');
        $purl = trim($page->url(), '/');
        $rest = '';
        if (mb_strpos($rurl, $purl) === 0) {
            $rest = mb_substr($rurl, mb_strlen($purl));
        }
        $segments = array_map(
            'rawurldecode',
            array_filter(
                explode('/', trim($rest, '/')),
                function ($v) {
                    return $v !== '';
                }
            )
        );
        if ((int)($segments[0] ?? 0)) {
            $news = $this->service->single((int)$segments[0]);
            if (!$news) {
                throw new RuntimeException('Page not found', 404);
            }
            return new Response(
                200,
                $this->views->render(
                    'news::templates/single',
                    [
                        'page' => $page,
                        'widgets' => $widgets,
                        'news' => $news
                    ]
                )
            );
        }
        $p = max(1, $req->getQuery('p', 1, 'int'));
        $l = (int)($this->params['perpage'] ?? 10);
        $listing = $this->service->listing((int)($this->params['tags'] ?? 0), $p, $l);
        return new Response(
            200,
            $this->views->render(
                'news::templates/listing',
                [
                    'page' => $page,
                    'widgets' => $widgets,
                    'news' => $listing,
                    'c' => $listing->count(),
                    'p' => $p,
                    'l' => $l,
                    'segments' => $segments
                ]
            )
        );
    }
}
