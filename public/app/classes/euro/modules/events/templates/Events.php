<?php

declare(strict_types=1);

namespace euro\modules\events\templates;

use euro\modules\events\data\EventsService;
use League\Plates\Engine;
use vakata\http\Request;
use webpublic\components\Page;
use vakata\http\Response;
use vakata\database\DBException;
use Throwable;
use Exception;
use webpublic\modules\TemplateInterface;

class Events implements TemplateInterface
{
    /**
     * @param EventsService $events
     * @param Engine $views
     * @param array<string,mixed> $params
     */
    public function __construct(
        protected EventsService $events,
        protected Engine $views,
        protected array $params = []
    ) {
        if (!$views->getFolders()->exists('events')) {
            $views->addFolder('events', __DIR__ . '/../views');
        }
    }
    /**
     * @param Request $req
     * @param Page $page
     * @param array<string,\webpublic\modules\WidgetInterface[]> $widgets
     * @return Response
     * @throws DBException
     * @throws Exception
     * @throws Throwable
     */
    public function process(Request $req, Page $page, array $widgets = []): Response
    {
        $rurl = trim($req->getUrl()->getRealPath(), '/');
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

        if (count($segments) === 1 && (int) $segments[0]) {
            return $this->single((int) $segments[0], $req, $page, $widgets);
        }

        return $this->list($req, $page, $widgets);
    }
    /**
     * @param Request $req
     * @param Page $page
     * @param array<string,\webpublic\modules\WidgetInterface[]> $widgets
     * @return Response
     * @throws DBException
     * @throws Throwable
     * @throws Exception
     */
    protected function list(Request $req, Page $page, array $widgets = []): Response
    {
        $pagination = [
            'current'   => $req->getQuery('p', 1, 'int'),
            'perPage'   => (int) ($this->params['perpage'] ?? 10)
        ];

        $data = $this->events->list(
            $page->language()->lang(),
            /** @phpstan-ignore-next-line */
            array_filter($this->params['tags'] ?? []),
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

        $upcoming = $this->events->upcoming(
            $page->language()->lang(),
            /** @phpstan-ignore-next-line */
            array_filter($this->params['tags'] ?? [])
        );

        return new Response(
            200,
            $this->views->render(
                'events::templates/events-list',
                [
                    'page'          => $page,
                    'widgets'       => $widgets,
                    'past'          => $data['events'],
                    'upcoming'      => $upcoming,
                    'pagination'    => $pagination
                ]
            )
        );
    }
    /**
     * @param int $id
     * @param Request $req
     * @param Page $page
     * @param array<string,\webpublic\modules\WidgetInterface[]> $widgets
     * @return Response
     * @throws DBException
     * @throws Exception
     * @throws Throwable
     */
    protected function single(int $id, Request $req, Page $page, array $widgets = []): Response
    {
        $event = $this->events->single($page->language()->lang(), $id);

        if (!$event) {
            throw new \Exception('Not found', 404);
        }

        return new Response(
            200,
            $this->views->render(
                'events::templates/events-single',
                [
                    'page'      => $page,
                    'widgets'   => $widgets,
                    'event'     => $event
                ]
            )
        );
    }
}
