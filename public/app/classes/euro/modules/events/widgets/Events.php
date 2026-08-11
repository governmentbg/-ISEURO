<?php

declare(strict_types=1);

namespace euro\modules\events\widgets;

use euro\modules\AbstractWidget;
use euro\modules\events\data\EventsService;
use League\Plates\Engine;
use webpublic\components\Page;

class Events extends AbstractWidget
{
    /**
     * @param EventsService $events
     * @param Engine $views
     * @param array<string,mixed> $params
     */
    public function __construct(
        protected EventsService $events,
        protected Page $page,
        protected Engine $views,
        protected array $params = []
    ) {
        parent::__construct($views, $params);
    }
    protected function registerViews(): void
    {
        if (!$this->views->getFolders()->exists('events')) {
            $this->views->addFolder('events', __DIR__ . '/../views');
        }
    }
    public function render(): string
    {
        return $this->views->render(
            'events::widgets/events',
            [
                'events'    => $this->events->lates(
                    $this->page->language()->lang(),
                    isset($this->params['tags']) && is_array($this->params['tags']) ?
                        $this->params['tags'] :
                        [],
                    isset($this->params['count']) && (int) $this->params['count'] ?
                        (int) $this->params['count'] :
                        6
                ),
                'link'  => isset($this->params['link']) && strlen(trim($this->params['link'])) ?
                    $this->params['link'] :
                    null
            ]
        );
    }
}
