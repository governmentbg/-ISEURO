<?php

declare(strict_types=1);

namespace webpublic\modules\pages\widgets;

use League\Plates\Engine;
use webpublic\modules\WidgetInterface;

class Text implements WidgetInterface
{
    /**
     * @param Engine $views
     * @param array<string,mixed> $params
     */
    public function __construct(
        protected Engine $views,
        protected array $params = []
    ) {
        if (!$views->getFolders()->exists('pages')) {
            $views->addFolder('pages', __DIR__ . '/../views');
        }
    }
    public function render(): string
    {
        return $this->views->render('pages::widgets/text', [ 'content' => $this->params['textarea'] ?? '' ]);
    }
}
