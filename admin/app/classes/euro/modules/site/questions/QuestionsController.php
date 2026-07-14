<?php

declare(strict_types=1);

namespace euro\modules\site\questions;

use euro\modules\site\questions\QuestionsService;
use vakata\http\Request as Request;
use vakata\http\Response as Response;
use League\Plates\Engine as Views;
use vakata\collection\Collection;
use vakata\database\schema\Entity;
use vakata\html\Field;
use vakata\html\Form;
use vakata\html\HTML;
use vakata\html\Table;
use vakata\html\TableColumn;
use vakata\html\TableRow;
use vakata\intl\Intl;
use vakata\user\User;
use webadmin\modules\site\crud\CRUDController;

class QuestionsController extends CRUDController
{
    private QuestionsService $service;

    public static function permissions(): array
    {
        return [ 'questions/publish', 'questions/publish_own' ];
    }
    public static function widgets(): array
    {
        return [ 'questions' ];
    }
    public function widget(string $name, array $data, array $context = []): Form
    {
        switch ($name) {
            case 'questions':
                return (new Form())
                    ->addField(
                        new Field('text', ['name' => 'title'], ['label' => 'pages.templates.questions.title'])
                    )
                    ->addField(
                        new Field(
                            'textarea',
                            ['name' => 'description'],
                            ['label' => 'pages.templates.questions.description']
                        )
                    )
                    ->addField(
                        (new Field('multipleselect', ['name' => 'tags[]'], ['label' => 'pages.templates.news.tags']))
                            ->setOption('values', $this->service->tags())
                    )
                    ->populate($data)
                    ->setLayout([['title:6', 'tags[]:4', 'description:6']]);
            default:
                return new Form();
        }
    }

    public function __construct(Request $request, Response $response, Views $views, QuestionsService $service, User $u)
    {
        if (!$u->site) {
            throw new \Exception('No site for user');
        }
        parent::__construct($request, $response, $views, $service);
        $this->service = $service;
    }

    /**
     * @param iterable<\vakata\database\schema\Entity> $entities
     * @return Table
     */
    protected function getTable(iterable $entities): Table
    {
        $table = parent::getTable($entities);
        $langs = $this->service->getLanguages();

        $table
            ->removeColumn('id')
            ->removeColumn('usr')
            ->removeColumn('_created')
            ->removeColumn('_updated')
            ->removeColumn('answer')
            ->removeColumn('org')
            ->removeColumn('image')
            ->removeColumn('video_url')
            ->removeColumn('button_text')
            ->removeColumn('button_url')
            ->removeColumn('site');
        $table
            ->getColumn('hidden')
                ->setMap(function (mixed $v) {
                    return new HTML(
                        '<button
                            data-value="1"
                            data-field="hidden"
                            class="state-button ui mini basic icon button ' . ($v ? 'hide' : '') . '">
                                <i class="ui eye icon"></i></button>' .
                        '<button
                            data-value="0"
                            data-field="hidden"
                            class="state-button ui mini basic icon button ' . (!$v ? 'hide' : '') . '">
                                <i class="ui eye slash icon"></i></button>'
                    );
                });
        $table
            ->getColumn('lang')
                ->setMap(function (mixed $v) use ($langs) {
                    return $langs[$v] ?? '';
                });
        $table->addColumn(
            (new TableColumn('tags.tag'))
                ->setMap(function (mixed $k, Entity $row) {
                    $tags = [];
                    foreach ($row->tags as $tag) {
                        $tags[] = '<span class="ui horizontal label">' . $tag->name . '</span>';
                    }
                    return new HTML(implode('', $tags));
                })
                ->setFilter(
                    (new Form())
                        ->addField(new Field(
                            "multipleselect",
                            [ 'name' => 'tags.tag[]' ],
                            [ 'label' => $this->module . '.filters.tags', 'values' => $this->service->tags() ]
                        ))
                )
        );
        Collection::from($table->getRows())->each(function (TableRow $v) {
            if ($v->hasOperation('update')) {
                $v->removeOperation('read');
            }
        });
        return $table;
    }

    protected function getForm(): Form
    {
        $form = parent::getForm();
        $form
            ->removeField('id')
            ->removeField('usr');
        $form->getField('question')
            ->setType('textarea');
        $form->getField('answer')
            ->setType('richtext');
        $form->getField('hidden')
            ->setType('checkbox');
        $form->getField('lang')
            ->setType('select')
            ->setOption('values', $this->service->getLanguages());
        $form->addField(
            new Field(
                'tags',
                [ 'name' => '_tags[]' ],
                [ 'label' => $this->module . '.columns.tags', 'values' => $this->service->tags() ]
            )
        );
        $form->getField('image')
            ->setType('image');

        return $form;
    }
}
