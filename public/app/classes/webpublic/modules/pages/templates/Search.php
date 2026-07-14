<?php

declare(strict_types=1);

namespace webpublic\modules\pages\templates;

use League\Plates\Engine;
use vakata\database\DBInterface;
use vakata\http\Request;
use webpublic\components\Page;
use vakata\http\Response;
use webpublic\components\Site;
use webpublic\modules\TemplateInterface;

class Search implements TemplateInterface
{
    /**
     * @param DBInterface $db
     * @param Engine $views
     * @param array<string,mixed> $params
     */
    public function __construct(
        protected DBInterface $db,
        protected Site $site,
        protected Engine $views,
        protected array $params = []
    ) {
        if (!$views->getFolders()->exists('pages')) {
            $views->addFolder('pages', __DIR__ . '/../views');
        }
    }
    public function process(Request $req, Page $page, array $widgets = []): Response
    {
        $q = (string)$req->getQuery('q', '', 'string');
        $l = max(10, $this->params['perpage'] ?? 10);
        $p = max(1, $req->getQuery('p', 1, 'int'));

        $results = null;
        if (strlen($q)) {
            switch ($this->db->driverName()) {
                case 'mysql':
                    $results = $this->db->table('search_index')
                        ->where(
                            'MATCH (title, data) AGAINST (?) AND lang = ?',
                            [ $q, $page->language()->lang() ]
                        );
                    break;
                case 'postgre':
                    $dictionaries = [
                        'bg' => 'bulgarian',
                        'en' => 'english'
                    ];
                    $results = $this->db->table('search_index')
                        ->where(
                            'tsindex @@ websearch_to_tsquery(?, ?) AND lang = ?',
                            [ $dictionaries[$page->language()->code()] ?? 'simple', $q, $page->language()->lang() ]
                        );
                    break;
                default:
                    $results = $this->db->table('search_index')
                        ->where(
                            '(title LIKE ? OR data LIKE ?) AND lang = ?',
                            [
                                '%' . str_replace(['%', '_'], ['\\%','\\_'], $q) . '%',
                                '%' . str_replace(['%', '_'], ['\\%','\\_'], $q) . '%',
                                $page->language()->lang()
                            ]
                        );
                    break;
            }

            $results
                ->filter('site', $this->site->id())
                ->paginate($p, $l)
                ->columns([ 'url', 'title' ]);
        }

        return new Response(
            200,
            $this->views->render(
                'pages::templates/search',
                [
                    'page' => $page,
                    'q' => $q,
                    'p' => $p,
                    'l' => $l,
                    'c' => $results ? $results->count() : 0,
                    'results' => $results ? $results->select() : [],
                    'widgets' => $widgets
                ]
            )
        );
    }
}
