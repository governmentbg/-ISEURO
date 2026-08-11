<?php

declare(strict_types=1);

namespace euro\modules\site\galleries;

use vakata\http\Request as Request;
use vakata\http\Response as Response;
use League\Plates\Engine as Views;
use vakata\html\Field;
use vakata\html\Form;
use vakata\intl\Intl;
use vakata\user\User;
use webadmin\modules\site\galleries\GalleriesController as WebadminGalleriesController;
use webadmin\modules\site\galleries\GalleriesService;

class GalleriesController extends WebadminGalleriesController
{
    private GalleriesService $service;

    public static function templates(): array
    {
        return [ 'gallery' => [] ];
    }
    public function template(string $name, array $data, array $context, Intl $intl): Form
    {
        if ($name !== 'gallery') {
            return new Form();
        }
        return (new Form())
            ->addField(
                new Field('text', ['name' => 'perpage'], ['label' => 'pages.templates.gallery.perpage'])
            )
            ->addField(
                (new Field('multipleselect', ['name' => 'tags[]'], ['label' => 'pages.templates.gallery.tags']))
                    ->setOption('values', $this->service->tags())
            )
            ->setLayout([ [ 'perpage:4', 'tags[]:12'] ])
            ->populate($data);
    }
    public static function widgets(): array
    {
        return [ 'galleries', 'image' ];
    }
    public function widget(string $name, array $data, array $context = []): Form
    {
        switch ($name) {
            case 'galleries':
                return (new Form())
                    ->addField(
                        new Field('text', ['name' => 'title'], ['label' => 'pages.templates.galleries.title'])
                    )
                    ->addField(
                        (new Field(
                            'multipleselect', ['name' => 'tags[]'],
                            ['label' => 'pages.templates.galleries.tags']
                        ))
                    )
                    ->addField(
                        new Field('text', ['name' => 'count'], ['label' => 'pages.templates.galleries.count'])
                    )
                    ->addField(
                        new Field('text', ['name' => 'link'], ['label' => 'pages.templates.galleries.link'])
                    )
                    ->populate($data)
                    ->setLayout([['title:6', 'tags[]:4', 'link:4', 'count:2' ]]);
            case 'image':
                return (new Form())
                    ->addField(
                        new Field('text', ['name' => 'title'], ['label' => 'pages.templates.galleries.title'])
                    )
                    ->addField(
                        new Field('text', ['name' => 'link_title'], ['label' => 'pages.templates.galleries.link_title'])
                    )
                    ->addField(
                        new Field('text', ['name' => 'link'], ['label' => 'pages.templates.galleries.link'])
                    )
                    ->addField(
                        new Field('image', ['name' => 'image'], ['label' => 'pages.templates.galleries.image'])
                    )
                    ->addField(
                        new Field('richtext', ['name' => 'content'], ['label' => 'pages.templates.galleries.content'])
                    )
                    ->addField(
                        new Field(
                            'select',
                            [ 'name' => 'type' ],
                            [
                                'label' => 'pages.templates.galleries.type',
                                'values' => [
                                    1 => 'Снимка ляво, текст дясно',
                                    2 => 'Текст ляво, снимка дясно',
                                    3 => 'Без снимка',
                                    4 => 'Без текст'
                                ]
                            ]
                        )
                    )
                    ->populate($data)
                    ->setLayout([
                        [ 'title:6', 'link_title:5', 'link:5' ],
                        [ 'image' ] ,
                        [ 'content' ]
                    ]);
            default:
                return new Form();
        }
    }

    public function __construct(Request $request, Response $response, Views $views, GalleriesService $service, User $u)
    {
        if (!$u->site) {
            throw new \Exception('No site for user');
        }
        parent::__construct($request, $response, $views, $service, $u);
        $this->service = $service;
    }
}
