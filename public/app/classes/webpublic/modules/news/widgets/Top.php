<?php

declare(strict_types=1);

namespace webpublic\modules\news\widgets;

use League\Plates\Engine;
use webpublic\modules\news\data\NewsService;
use webpublic\modules\WidgetInterface;

class Top implements WidgetInterface
{
    /**
     * @param NewsService $news
     * @param Engine $views
     * @param array<string,mixed> $params
     */
    public function __construct(
        protected NewsService $news,
        protected Engine $views,
        protected array $params = []
    ) {
        if (!$views->getFolders()->exists('news')) {
            $views->addFolder('news', __DIR__ . '/../views');
        }
    }
    public function render(): string
    {
        return $this->views->render(
            'news::widgets/top',
            [
                'news' => $this->news->top(
                    (int)($this->params['tag'] ?? 0),
                    (int)($this->params['count'] ?? 3)
                )
            ]
        );
    }
}
