<?php

declare(strict_types=1);

namespace euro\modules\milestones\widgets;

use euro\modules\AbstractWidget;
use euro\modules\milestones\data\MilestonesService;
use League\Plates\Engine;
use vakata\collection\Collection;
use webpublic\components\Page;

class Milestones extends AbstractWidget
{
    /**
     * @param MilestonesService $milestones
     * @param Page $page
     * @param Engine $views
     * @param array<string,mixed> $params
     */
    public function __construct(
        protected MilestonesService $milestones,
        protected Page $page,
        protected Engine $views,
        protected array $params = []
    ) {
        parent::__construct($views, $params);
    }
    protected function registerViews(): void
    {
        if (!$this->views->getFolders()->exists('milestones')) {
            $this->views->addFolder('milestones', __DIR__ . '/../views');
        }
    }
    public function render(): string
    {
        $milestones = Collection::from(
            array_chunk(
                $this->milestones
                    ->all($this->page->language()->lang())
                    ->toArray(),
                4
            )
        );

        return $this->views->render(
            'milestones::widgets/milestones',
            [
               'title'      => $this->params['title'] ?? null,
               'milestones' => $milestones
            ]
        );
    }
}
