<?php

declare(strict_types=1);

namespace euro\modules\site\videos;

use DateTime;
use vakata\http\Request as Request;
use vakata\http\Response as Response;
use League\Plates\Engine as Views;
use vakata\html\Field;
use vakata\html\TableColumn;
use vakata\html\HTML;
use vakata\html\Form;
use vakata\html\Table;
use vakata\html\TableRow;
use webadmin\modules\site\crud\CRUDController;
use vakata\collection\Collection;
use vakata\database\schema\Entity;
use vakata\intl\Intl;
use vakata\user\User;

class VideosController extends CRUDController
{
    private VideosService $service;

    public static function permissions(): array
    {
        return ['videos/publish', 'videos/publish_own'];
    }
    public static function templates(): array
    {
        return [ 'videos' => [] ];
    }
    public function template(string $name, array $data, array $context = []): Form
    {
        if ($name !== 'videos') {
            return new Form();
        }
        return (new Form())
            ->addField(
                new Field('text', ['name' => 'perpage'], ['label' => 'pages.templates.videos.perpage'])
            )
            ->addField(
                (new Field('multipleselect', ['name' => 'tags[]'], ['label' => 'pages.templates.videos.tags']))
                    ->setOption('values', $this->service->tags())
            )
            ->populate($data);
    }
    public static function widgets(): array
    {
        return [ 'main', 'videos', 'latest' ];
    }
    public function widget(string $name, array $data, array $context = []): Form
    {
        $tags = $this->service->tags();
        switch ($name) {
            case 'main':
                return (new Form())
                    ->addField(
                        new Field('text', ['name' => 'title'], ['label' => 'pages.templates.videos.title'])
                    )
                    ->addField(
                        (new Field('multipleselect', ['name' => 'tags[]'], ['label' => 'pages.templates.videos.tags']))
                            ->setOption('values', $tags)
                    )
                    ->populate($data)
                    ->setLayout([['title:10', 'tags[]:6']]);
            case 'videos':
                return (new Form())
                    ->addField(
                        new Field('text', ['name' => 'title'], ['label' => 'pages.templates.videos.title'])
                    )
                    ->addField(
                        (new Field('multipleselect', ['name' => 'tags[]'], ['label' => 'pages.templates.videos.tags']))
                            ->setOption('values', $tags)
                    )
                    ->addField(
                        new Field('text', ['name' => 'count'], ['label' => 'pages.templates.videos.count'])
                    )
                    ->addField(
                        new Field('text', ['name' => 'link'], ['label' => 'pages.templates.videos.link'])
                    )
                    ->populate($data)
                    ->setLayout([[ 'title:6', 'tags[]:4', 'link:4', 'count:2']]);
            case 'latest':
                return (new Form())
                    ->addField(
                        new Field('text', ['name' => 'title'], ['label' => 'pages.templates.videos.title'])
                    )
                    ->addField(
                        (new Field('multipleselect', ['name' => 'tags[]'], ['label' => 'pages.templates.videos.tags']))
                            ->setOption('values', $tags)
                    )
                    ->addField(
                        new Field('text', ['name' => 'link'], ['label' => 'pages.templates.videos.link'])
                    )
                    ->addField(
                        new Field(
                            'json',
                            [ 'name' => 'rows' ],
                            [
                                'label'     => 'pages.templates.videos.rows',
                                'form'      => (new Form())
                                    ->addField(
                                        (new Field(
                                                'multipleselect',
                                                [ 'name'    => 'tags[]' ],
                                                [ 'label'   => 'pages.templates.videos.tags' ]
                                            )
                                        )
                                        ->setOption('values', $tags)
                                    )
                            ]
                        )
                    )
                    ->populate($data)
                    ->setLayout([
                        [ 'title:8', 'tags[]:4', 'link:4' ],
                        [ 'rows' ]
                    ]);
            default:
                return new Form();
        }
    }

    public function __construct(Request $request, Response $response, Views $views, VideosService $service, User $u)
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
            ->removeColumn('video')
            ->removeColumn('usr')
            ->removeColumn('_created')
            ->removeColumn('_updated')
            ->removeColumn('visible_beg')
            ->removeColumn('visible_end')
            ->removeColumn('editor')
            ->removeColumn('content')
            ->removeColumn('_status')
            ->removeColumn('org')
            ->removeColumn('grp')
            ->removeColumn('site')
            ->removeColumn('file')
            ->removeColumn('video_url')
            ->removeColumn('poster')
            ->addColumn(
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
            )
            ->getColumn('fordate')
                ->setMap(function (mixed $v) {
                    return new HTML(
                        '<i class="ui clock icon"></i> ' .
                        (($temp = DateTime::createFromFormat('Y-m-d', $v)) ?
                            $temp->format('d.m.Y') : ''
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
            ->removeField('video')
            ->removeField('usr');
        $form->getField('content')
            ->setType('richtext');
        $form->getField('hidden')
            ->setType('checkbox');
        $form->getField('lang')
            ->setType('select')
            ->setOption('values', $this->service->getLanguages());
        $form->getField('file')
            ->setType('file')
            ->setOption('types', 'mp4');

        $form->getField('visible_beg')->setValue(date('Y-m-d H:i:s'));
        $form->addField(
            new Field(
                'tags',
                [ 'name' => '_tags[]' ],
                [ 'label' => $this->module . '.columns.tags', 'values' => $this->service->tags() ]
            )
        );
        $form->getField('poster')
            ->setType('image');

        return $form;
    }
}
