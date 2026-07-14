<?php

declare(strict_types=1);

namespace euro\modules\site\news;

use vakata\http\Request as Request;
use vakata\http\Response as Response;
use League\Plates\Engine as Views;
use vakata\html\Field;
use vakata\html\Form;
use vakata\intl\Intl;
use vakata\user\User;
use webadmin\modules\site\news\NewsController as WebadminNewsController;
use euro\modules\site\news\NewsService;
use vakata\html\Table;

class NewsController extends WebadminNewsController
{
    private NewsService $service;

    public function __construct(Request $request, Response $response, Views $views, NewsService $service, User $u)
    {
        parent::__construct($request, $response, $views, $service, $u);
        $this->service = $service;
        if (!$this->views->getFolders()->exists('news')) {
            $this->views->addFolder('news', __DIR__ . '/views');
        }
    }
    public static function templates(): array
    {
        return [ 'news' => [] ];
    }
    public function template(string $name, array $data, array $context, Intl $intl): Form
    {
        if ($name !== 'news') {
            return new Form();
        }
        return (new Form())
            ->addField(
                new Field('text', ['name' => 'perpage'], ['label' => 'pages.templates.news.perpage'])
            )
            ->addField(
                (new Field('multipleselect', ['name' => 'tags[]'], ['label' => 'pages.templates.news.tags']))
                    ->setOption('values', $this->service->tags())
            )
            ->addField(
                new Field(
                    'select',
                    [ 'name' => 'date' ],
                    [
                        'label'     => 'pages.templates.news.date',
                        'values'    => [
                            1 => 'Пълна дата',
                            2 => 'Месец и година',
                            3 => 'Без дата'
                        ]
                    ]
                )
            )
            ->populate($data)
            ->setLayout([['perpage:4', 'tags[]:6', 'date:6']]);
    }
    public static function widgets(): array
    {
        return [ 'news' ];
    }
    public function widget(string $name, array $data, array $context, Intl $intl): Form
    {
        switch ($name) {
            case 'news':
                return (new Form())
                    ->addField(
                        new Field('text', ['name' => 'title'], ['label' => 'pages.templates.news.title'])
                    )
                    ->addField(
                        new Field('text', ['name' => 'count'], ['label' => 'pages.templates.news.count'])
                    )
                    ->addField(
                        (new Field('multipleselect', ['name' => 'tags[]'], ['label' => 'pages.templates.news.tags']))
                            ->setOption('values', $this->service->tags())
                    )
                    ->addField(
                        new Field('checkbox', ['name' => 'top'], ['label' => 'pages.templates.news.top'])
                    )
                    ->addField(
                        new Field('text', ['name' => 'link'], ['label' => 'pages.templates.news.link'])
                    )
                    ->populate($data)
                    ->setLayout([['title:4', 'tags[]:4', 'link:4', 'count:2', 'top:2']]);
            default:
                return new Form();
        }
    }
    protected function getForm(): Form
    {
        $form = parent::getForm();
        $form->addField(
            (new Field('images', ['name' => 'images'], ['label' => $this->module . '.columns.images']))
                ->setOption('editor', true)
                ->setOption(
                    'form',
                    (new Form())
                        ->addField(new Field("text", ["name" => "title"], ["label" => $this->module . ".images.title"]))
                        ->addField(
                            new Field(
                                "textarea",
                                ["name" => "description"],
                                ["label" => $this->module . ".images.description"]
                            )
                        )
                )
        );
        $form->addField(
            (new Field('files', ['name' => 'documents'], ['label' => $this->module . '.columns.documents']))
                ->setOption(
                    'form',
                    (new Form())
                        ->addField(new Field("text", ["name" => "name"], ["label" => $this->module . ".images.name"]))
                )
        );

        return $form;
    }
    protected function getTable(iterable $entities): Table
    {
        $table = parent::getTable($entities);
        $table->removeColumn('slug');

        return $table;
    }
}
