<?php

declare(strict_types=1);

namespace euro\modules\site\banners;

use vakata\html\Field;
use vakata\html\Form;

class BannersController
{
    public static function widgets(): array
    {
        return [ 'banners' ];
    }
    public function widget(string $name, array $data, array $context = []): Form
    {
        switch ($name) {
            case 'banners':
                return (new Form())
                    ->addField(
                        new Field('text', ['name' => 'title'], ['label' => 'pages.templates.banners.title'])
                    )
                    ->addField(
                        new Field('text', ['name' => 'count'], ['label' => 'pages.templates.banners.count'])
                    )
                    ->addField(
                        new Field(
                            'json',
                            [ 'name' => 'images' ],
                            [
                                'label' => 'pages.templates.banners.images',
                                'form'  => (new Form())
                                    ->addField(
                                        new Field(
                                            'image',
                                            [ 'name' => 'image' ],
                                            [ 'label' => 'pages.templates.banners.images.image' ]
                                        )
                                    )
                                    ->addField(
                                        new Field(
                                            'text',
                                            [ 'name' => 'link' ],
                                            [ 'label' => 'pages.templates.banners.images.link' ]
                                        )
                                    )
                                    ->addField(
                                        new Field(
                                            'textarea',
                                            [ 'name' => 'description' ],
                                            [ 'label' => 'pages.templates.banners.images.description' ]
                                        )
                                    )
                            ]
                        )
                    )
                    ->addField(
                        new Field('checkbox', ['name' => 'light'], ['label' => 'pages.templates.banners.light'])
                    )
                    ->populate($data)
                    ->setLayout([
                        [ 'title:10', 'count:4', 'light' ],
                        [ 'images' ]
                    ]);
            default:
                return new Form();
        }
    }
}
