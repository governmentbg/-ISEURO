<?php

declare(strict_types=1);

namespace euro\modules\videos\widgets;

use euro\modules\AbstractWidget;
use euro\modules\videos\data\VideosService;
use League\Plates\Engine;
use webpublic\components\Page;

class Latest extends AbstractWidget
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
        $lang = $this->page->language()->lang();
        $top = $this->videos->lates($lang, [], [], 1)[0] ?? null;
        $videos = [];

        $rows = json_decode($this->params['rows'], true);
        $exclude = [];
        if (isset($top)) {
            $exclude[] = $top->video;
        }

        foreach ($rows as $row) {
            $temp = $this->videos->lates($lang, $row['tags'], $exclude, 1)[0] ?? null;

            if (isset($temp)) {
                $videos[] = $temp;
                $exclude[] = $temp->video;
            }
        }

        return $this->views->render(
            'videos::widgets/videos',
            [
                'top'       => $top,
                'link'  => isset($this->params['link']) && strlen(trim($this->params['link'])) ?
                    $this->params['link'] :
                    null,
                'videos'    => $videos
            ]
        );
    }
}
