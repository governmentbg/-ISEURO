<?php

declare(strict_types=1);

namespace euro\modules\questions\widgets;

use euro\modules\AbstractWidget;
use euro\modules\questions\data\QuestionsService;
use League\Plates\Engine;
use webpublic\components\Page;

class Questions extends AbstractWidget
{
    /**
     * @param QuestionsService $questions
     * @param Page $page
     * @param Engine $views
     * @param array<string,mixed> $params
     */
    public function __construct(
        protected QuestionsService $questions,
        protected Page $page,
        protected Engine $views,
        protected array $params = []
    ) {
        parent::__construct($views, $params);
    }
    protected function registerViews(): void
    {
        if (!$this->views->getFolders()->exists('questions')) {
            $this->views->addFolder('questions', __DIR__ . '/../views');
        }
    }
    public function render(): string
    {
        return $this->views->render(
            'questions::widgets/questions',
            [
               'title'          => $this->params['title'] ?? null,
               'description'    => $this->params['description'] ?? null,
               'questions'      => $this->questions->all(
                   $this->page->language()->lang(),
                   $this->params['tags'] ?? []
               ),
               'identifier'     => $this->getIdentifier()
            ]
        );
    }
}
