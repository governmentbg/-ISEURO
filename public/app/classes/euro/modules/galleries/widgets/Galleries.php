<?php

declare(strict_types=1);

namespace euro\modules\galleries\widgets;

use euro\modules\AbstractWidget;
use euro\modules\galleries\data\GalleriesService;
use League\Plates\Engine;
use webpublic\components\Page;

class Galleries extends AbstractWidget
{
    /**
     * @param GalleriesService $galleries
     * @param Page $page
     * @param Engine $views
     * @param array<string,mixed> $params
     */
    public function __construct(
        protected GalleriesService $galleries,
        protected Page $page,
        protected Engine $views,
        protected array $params = []
    ) {
        parent::__construct($views, $params);
    }
    protected function registerViews(): void
    {
        if (!$this->views->getFolders()->exists('galleries')) {
            $this->views->addFolder('galleries', __DIR__ . '/../views');
        }
    }
    public function render(): string
    {
        $galleries = $this->galleries->lates(
            $this->page->language()->lang(),
            isset($this->params['tags']) && is_array($this->params['tags']) ?
                $this->params['tags'] :
                [],
            isset($this->params['count']) && (int) $this->params['count'] ?
                (int) $this->params['count'] :
                3
        );
        if (count($galleries)) {
            $top = $galleries[0];
            $galleries = $galleries->rest(1);
        }

        return $this->views->render(
            'galleries::widgets/galleries',
            [
                'top'       => $top ?? null,
                'galleries' => $galleries,
                'link'      => isset($this->params['link']) && strlen(trim($this->params['link'])) ?
                    $this->params['link'] :
                    null
            ]
        );
    }
}
