<?php

declare(strict_types=1);

namespace euro\modules\site\events;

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

class EventsController extends CRUDController
{
    private EventsService $service;

    public static function permissions(): array
    {
        return [ 'events/publish', 'events/publish_own' ];
    }
    public static function templates(): array
    {
        return [ 'events' => [] ];
    }
    public function template(string $name, array $data, array $context, Intl $intl): Form
    {
        if ($name !== 'events') {
            return new Form();
        }
        return (new Form())
            ->addField(
                new Field('text', ['name' => 'perpage'], ['label' => 'pages.templates.events.perpage'])
            )
            ->addField(
                (new Field('multipleselect', ['name' => 'tags[]'], ['label' => 'pages.templates.events.tags']))
                    ->setOption('values', $this->service->tags())
            )
            ->addField(
                new Field('checkbox', ['name' => 'calendar'], ['label' => 'pages.templates.events.calendar'])
            )
            ->populate($data)
            ->setLayout([['perpage:6', 'tags[]:6', 'calendar:4']]);
    }
    public static function widgets(): array
    {
        return [ 'events' ];
    }
    public function widget(string $name, array $data, array $context, Intl $intl): Form
    {
        switch ($name) {
            case 'events':
                return (new Form())
                    ->addField(
                        new Field('text', ['name' => 'title'], ['label' => 'pages.templates.events.title'])
                    )
                    ->addField(
                        (new Field('multipleselect', ['name' => 'tags[]'], ['label' => 'pages.templates.events.tags']))
                            ->setOption('values', $this->service->tags())
                    )
                    ->addField(
                        new Field('text', ['name' => 'count'], ['label' => 'pages.templates.events.count'])
                    )
                    ->addField(
                        new Field(
                            'select',
                            ['name' => 'type'],
                            [
                                'label'     => 'pages.templates.events.type',
                                'values'    => [
                                    1   => 'само предстоящи и текущи',
                                    2   => 'само отминали',
                                    3   => 'предстоящи, текущи и минали'
                                ]
                            ]
                        )
                    )
                    ->addField(
                        new Field('text', ['name' => 'link'], ['label' => 'pages.templates.events.link'])
                    )
                    ->populate($data)
                    ->setLayout([['title:4', 'tags[]:4', 'link:3', 'count:2', 'type:3' ]]);
            default:
                return new Form();
        }
    }

    public function __construct(Request $request, Response $response, Views $views, EventsService $service, User $u)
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
            ->removeColumn('event')
            ->removeColumn('usr')
            ->removeColumn('_created')
            ->removeColumn('_updated')
            ->removeColumn('end_date')
            ->removeColumn('files')
            ->removeColumn('content')
            ->removeColumn('organizer')
            ->removeColumn('address')
            ->removeColumn('phone')
            ->removeColumn('email')
            ->removeColumn('link')
            ->removeColumn('coordinates')
            ->removeColumn('org')
            ->removeColumn('site')
            ->removeColumn('video_url')
            ->getColumn('start_date')
                ->setMap(function (mixed $v) {
                    return new HTML(
                        '<i class="ui clock icon"></i> ' .
                        (($temp = DateTime::createFromFormat('Y-m-d H:i:s', $v)) ?
                            $temp->format('d.m.Y H:i') : ''
                        )
                    );
                });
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
            ->removeField('event')
            ->removeField('usr');
        $form->getField('start_date')
            ->setType('datetime');
        $form->getField('end_date')
            ->setType('datetime');
        $form->getField('coordinates')
            ->setType('map');
        $form->getField('content')
            ->setType('richtext');
        $form->getField('hidden')
            ->setType('checkbox');
        $form->getField('lang')
            ->setType('select')
            ->setOption('values', $this->service->getLanguages());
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
            new Field(
                'files',
                [ 'name' => 'files' ],
                [ 'label' => $this->module . '.columns.files' ]
            )
        );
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
