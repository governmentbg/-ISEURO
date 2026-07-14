<?php

declare(strict_types=1);

namespace euro\modules\documents\widgets;

use euro\modules\AbstractWidget;
use euro\modules\documents\data\DocumentsService;
use League\Plates\Engine;
use webpublic\components\Page;

class Documents extends AbstractWidget
{
    /**
     * @param DocumentsService $documents
     * @param Page $page
     * @param Engine $views
     * @param array<string,mixed> $params
     */
    public function __construct(
        protected DocumentsService $documents,
        protected Page $page,
        protected Engine $views,
        protected array $params = []
    ) {
        parent::__construct($views, $params);
    }
    protected function registerViews(): void
    {
        if (!$this->views->getFolders()->exists('documents')) {
            $this->views->addFolder('documents', __DIR__ . '/../views');
        }
    }
    public function render(): string
    {
        return $this->views->render(
            'documents::widgets/documents',
            [
               'documents' => $this->documents->lates(
                   $this->page->language()->lang(),
                   $this->params['tags'] ?? []
               )
            ]
        );
    }
}
