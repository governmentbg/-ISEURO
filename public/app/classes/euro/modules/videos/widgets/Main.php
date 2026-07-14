<?php

declare(strict_types=1);

namespace euro\modules\videos\widgets;

use euro\modules\AbstractWidget;
use euro\modules\videos\data\VideosService;
use League\Plates\Engine;
use webpublic\components\Page;

class Main extends AbstractWidget
{
    /**
     * @param VideosService $videos
     * @param Page $page
     * @param Engine $views
     * @param array<string,mixed> $params
     */
    public function __construct(
        protected VideosService $videos,
        protected Page $page,
        protected Engine $views,
        protected array $params = []
    ) {
        parent::__construct($views, $params);
    }
    protected function registerViews(): void
    {
        if (!$this->views->getFolders()->exists('videos')) {
            $this->views->addFolder('videos', __DIR__ . '/../views');
        }
    }
    public function render(): string
    {
        return $this->views->render(
            'videos::widgets/main',
            [
                'video' => $this->videos->lates(
                    $this->page->language()->lang(),
                    $this->params['tags'] ?? [],
                    [],
                    1
                )[0] ?? null
            ]
        );
    }
}
