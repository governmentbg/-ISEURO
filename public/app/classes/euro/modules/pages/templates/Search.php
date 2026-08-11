<?php

declare(strict_types=1);

namespace euro\modules\pages\templates;

use euro\modules\pages\data\SearchService;
use League\Plates\Engine;
use vakata\http\Request;
use webpublic\components\Page;
use vakata\http\Response;
use webpublic\modules\TemplateInterface;

class Search implements TemplateInterface
{
    /**
     * @param SearchService $service
     * @param Engine $views
     * @param array<string,mixed> $params
     */
    public function __construct(
        protected SearchService $service,
        protected Engine $views,
        protected array $params = []
    ) {
        if (!$views->getFolders()->exists('pages')) {
            $views->addFolder('pages', __DIR__ . '/../views');
        }
    }
    public function process(Request $req, Page $page, array $widgets = []): Response
    {
        $term = $req->getQuery('term', '', 'string');

        if (mb_strlen($term) > 3) {
            $pagination = [
                'current'   => $req->getQuery('p', 1, 'int'),
                'perPage'   => (int) ($this->params['perpage'] ?? 10)
            ];
            $data = $this->service->list(
                $page->language()->lang(),
                $term,
                $pagination['current'],
                $pagination['perPage']
            );

            $pagination['count'] = ceil($data['count'] / $pagination['perPage']);
            $max = $pagination['current'] + 5;
            if ($max > (int) $pagination['count']) {
                while ($max > (int) $pagination['count']) {
                    $max--;
                }
            }
            $min = $max - 10;
            if ($min < 1) {
                $min = 1;
                while ($max < 11 && $max < (int) $pagination['count']) {
                    $max++;
                }
            }
            $pagination['min'] = $min;
            $pagination['max'] = $max;

            $results = $data['results'];
        } else {
            $pagination = [];
            $results = [];
        }

        return new Response(
            200,
            $this->views->render(
                'pages::templates/search',
                [
                    'page'          => $page,
                    'widgets'       => $widgets,
                    'results'       => $results,
                    'pagination'    => $pagination,
                    'term'          => $term
                ]
            )
        );
    }
}
