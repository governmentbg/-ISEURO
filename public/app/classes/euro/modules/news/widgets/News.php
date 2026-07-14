<?php

declare(strict_types=1);

namespace euro\modules\news\widgets;

use euro\modules\AbstractWidget;
use euro\modules\news\data\NewsService;
use League\Plates\Engine;
use webpublic\components\Page;

class News extends AbstractWidget
{
    /**
     * @param NewsService $news
     * @param Page $page
     * @param Engine $views
     * @param array<string,mixed> $params
     */
    public function __construct(
        protected NewsService $news,
        protected Page $page,
        protected Engine $views,
        protected array $params = []
    ) {
        parent::__construct($views, $params);
    }
    protected function registerViews(): void
    {
        if (!$this->views->getFolders()->exists('news')) {
            $this->views->addFolder('news', __DIR__ . '/../views');
        }
    }
    public function render(): string
    {
        $news = $this->news->lates(
            $this->page->language()->lang(),
            isset($this->params['tags']) && is_array($this->params['tags']) ?
                $this->params['tags'] :
                [],
            isset($this->params['count']) && (int) $this->params['count'] ?
                (int) $this->params['count'] :
                3
        );
        if (count($news) && isset($this->params['top']) && (int) $this->params['top']) {
            $top = $news[0];
            $news = $news->rest(1);
        }

        return $this->views->render(
            'news::widgets/news',
            [
                'top'   => $top ?? null,
                'news'  => $news,
                'link'  => isset($this->params['link']) && strlen(trim($this->params['link'])) ?
                    $this->params['link'] :
                    null
            ]
        );
    }
}
