<?php

declare(strict_types=1);

namespace webadmin\modules\site\news;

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

class NewsController extends CRUDController
{
    private NewsService $service;

    public static function permissions(): array
    {
        return ['news/publish', 'news/publish_own'];
    }
    public static function templates(): array
    {
        return ['news' => []];
    }
    /** @SuppressWarnings(PHPMD.UnusedFormalParameter) */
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
                (new Field('select', ['name' => 'tags'], ['label' => 'pages.templates.news.tags']))
                    ->setOption('values', [$intl('pages.templates.news.notag')] + $this->service->tags())
            )
            ->populate($data);
    }
    public static function widgets(): array
    {
        return ['top'];
    }
    /** @SuppressWarnings(PHPMD.UnusedFormalParameter) */
    public function widget(string $name, array $data, array $context, Intl $intl): Form
    {
        switch ($name) {
            case 'top':
                return (new Form())
                    ->addField(
                        new Field('text', ['name' => 'count'], ['label' => 'pages.templates.news.count'])
                    )
                    ->addField(
                        (new Field('select', ['name' => 'tag'], ['label' => 'pages.templates.news.tags']))
                            ->setOption('values', [$intl('pages.templates.news.notag')] + $this->service->tags())
                    )
                    ->addField(
                        (new Field('json', ['name' => 'test'], ['label' => 'pages.templates.news.tags']))
                            ->setOption('form', (new Form())->addField(
                                new Field('text', ['name' => 'count1'], ['label' => 'pages.templates.news.count'])
                            )->addField(
                                new Field('text', ['name' => 'count2'], ['label' => 'pages.templates.news.count'])
                            ))
                    )
                    ->populate($data)
                    ->setLayout([['tag:12', 'count:4'], ['test']]);
            default:
                return new Form();
        }
    }

    public function __construct(Request $request, Response $response, Views $views, NewsService $service, User $u)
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
            ->removeColumn('news')
            ->removeColumn('usr')
            //->removeColumn('org')
            //->removeColumn('grp')
            ->removeColumn('_created')
            ->removeColumn('_updated')
            ->removeColumn('visible_beg')
            ->removeColumn('visible_end')
            ->removeColumn('image')
            ->removeColumn('editor')
            ->removeColumn('content')
            ->removeColumn('_status')
            ->removeColumn('org')
            ->removeColumn('grp')
            ->removeColumn('site')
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
            ->removeField('news')
            ->removeField('usr');
        $form->getField('image')->setType('image')->setOption('editor', true);
        $form->getField('content')->setType('richtext');
        $form->getField('hidden')->setType('checkbox');
        $form->getField('lang')->setType('select')->setOption('values', $this->service->getLanguages());

        $orig = $this->service->userOrganizations();
        $orgs = Collection::from($orig)
            ->map(function (array $v) use ($orig) {
                return [
                    'id' => $v['org'],
                    'text' => $v['title'],
                    'parent' => (int)$v['pid'] && isset($orig[$v['pid']]) ? (int)$v['pid'] : '#',
                    'icon' => $v['rgt'] - $v['lft'] > 1 ? 'ui icon cubes' : 'ui icon cube'
                ];
            })
            ->values()
            ->toArray();
        if (count($orgs) > 1) {
            $form
                ->addField(
                    new Field(
                        'tree',
                        [ 'name' => 'org' ],
                        [
                            'label' => '', //$module . '.columns.organization',
                            'values' => $orgs
                        ]
                    )
                );
        }

        // $form->addField(
        //     new Field(
        //         "json",
        //         ["name" => "positions"],
        //         [
        //             "label"   => "employees.positions",
        //             'delete'  => false,
        //             'reorder' => false,
        //             'add'     => true,
        //             "form"    => (new Form())
        //                 ->addClass('compact')
        //                 ->addField(new Field("hidden", ["name"=>"emp_pos"]))
        //                 ->addField(new Field("text", ["name"=>"department"], ["label"=>"employees.org"]))
        //                 ->addField(new Field("text", ["name"=>"position"], ["label"=>"employees.position"]))
        //                 ->addField(new Field("date", ["name"=>"beg"], ["label"=>"employees.beg"]))
        //             ->addField(new Field("date", ["name"=>"end"], ["label"=>"employees.end","clearButton" => true]))
        //         ]
        //     )
        // );

        //$form->getField('editor')
        //    ->setType('module')
        //    ->setOption('multiple', false)
        //    ->setOption('url', 'users')
        //    ->setOption('id', 'usr');
        $form->getField('visible_beg')->setValue(date('Y-m-d H:i:s'));
        $form->addField(
            new Field(
                'tags',
                [ 'name' => '_tags[]' ],
                [ 'label' => $this->module . '.columns.tags', 'values' => $this->service->tags() ]
            )
        );
        $form->addField(
            new Field(
                'module',
                [ 'name' => '_related' ],
                [
                    'label' => $this->module . '.columns.related',
                    'createUrl' => 'news/create',
                    'url' => 'news',
                    'id' => 'news',
                    'multiple' => true
                ]
            )
        );
        return $form;
    }
}
