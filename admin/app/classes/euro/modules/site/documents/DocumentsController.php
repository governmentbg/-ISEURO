<?php

declare(strict_types=1);

namespace euro\modules\site\documents;

use DateTime;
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

class DocumentsController extends CRUDController
{
    private DocumentsService $service;

    public static function permissions(): array
    {
        return [ 'documents/publish', 'documents/publish_own' ];
    }
    public static function widgets(): array
    {
        return [ 'documents' ];
    }
    public function widget(string $name, array $data, array $context, Intl $intl): Form
    {
        switch ($name) {
            case 'documents':
                return (new Form())
                    ->addField(
                        new Field('text', ['name' => 'title'], ['label' => 'pages.templates.documents.title'])
                    )
                    ->addField(
                        (new Field(
                            'multipleselect',
                            ['name' => 'tags[]'],
                            ['label' => 'pages.templates.documents.tags']
                        ))
                        ->setOption('values', $this->service->tags())
                    )
                    ->addField(
                        new Field('text', ['name' => 'count'], ['label' => 'pages.templates.documents.count'])
                    )
                    ->populate($data)
                    ->setLayout([[ 'title:8', 'tags[]:4', 'count:4' ]]);
            default:
                return new Form();
        }
    }

    public function __construct(Request $request, Response $response, Views $views, DocumentsService $service, User $u)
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
            ->removeColumn('document')
            ->removeColumn('usr')
            ->removeColumn('_created')
            ->removeColumn('_updated')
            ->removeColumn('file')
            ->removeColumn('content')
            ->removeColumn('org')
            ->removeColumn('grp')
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
            ->getColumn('top')
                ->setMap(function (mixed $v) {
                    return new HTML(
                        '<button
                            data-value="1"
                            data-field="top"
                            class="state-button ui mini basic icon button ' . ($v ? 'hide' : '') . '">
                                <i class="ui circle outline icon"></i></button>' .
                        '<button
                            data-value="0"
                            data-field="top"
                            class="state-button ui mini basic icon button ' . (!$v ? 'hide' : '') . '">
                                <i class="ui check circle blue icon"></i></button>'
                    );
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
        $table
            ->getColumn('lang')
                ->setMap(function (mixed $v) use ($langs) {
                    return $langs[$v] ?? '';
                });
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
            ->removeField('document')
            ->removeField('usr');
        $form->getField('file')
            ->setType('file');
        $form->getField('content')
            ->setType('textarea');
        $form->getField('hidden')
            ->setType('checkbox');
        $form->getField('lang')
            ->setType('select')
            ->setOption('values', $this->service->getLanguages());
        $form->getField('top')
            ->setType('checkbox');
        $form->addField(
            new Field(
                'tags',
                [ 'name' => '_tags[]' ],
                [ 'label' => $this->module . '.columns.tags', 'values' => $this->service->tags() ]
            )
        );

        return $form;
    }
}
