<?php

declare(strict_types=1);

namespace euro\modules\site\pages;

use euro\App;
use vakata\html\Form;
use vakata\html\Field;
use vakata\intl\Intl;
use vakata\user\User;
use webadmin\modules\site\pages\PagesController as WebadminPagesController;
use euro\modules\site\pages\PagesService;

class PagesController extends WebadminPagesController
{
    public function __construct(PagesService $service, Intl $intl, User $user, App $app)
    {
        parent::__construct($service, $intl, $user, $app);
    }
    public function template(string $name, array $data = [], array $context = []): Form
    {
        switch ($name) {
            case 'page':
                $form = (new Form())
                    ->addField(new Field('richtext', ['name' => 'content'], ['label' => '']))
                    ->setLayout([
                        ['content']
                    ]);
                break;
            case 'homepage':
                $form = (new Form())
                    ->addField(new Field('richtext', ['name' => 'content'], ['label' => '']));
                break;
            case 'search':
                $form = (new Form())
                    ->addField(
                        new Field('text', ['name' => 'perpage'], ['label' => 'pages.templates.search.perpage'])
                    );
                break;
            case 'sitemap':
                $form = new Form();
                break;
            case 'pageforum':
                $form = (new Form())
                    ->addField(
                        new Field(
                            'richtext',
                            [ 'name' => 'intro' ],
                            [ 'label' => 'pages.intro' ]
                        )
                    )
                    ->addField(
                        new Field(
                            'json',
                            [ 'name' => 'participants' ],
                            [
                                'label' => 'pages.participants',
                                'form'  => (new Form())
                                    ->addField(
                                        new Field(
                                            'text',
                                            [ 'name' => 'name' ],
                                            [ 'label' => 'pages.participants.name' ]
                                        )
                                    )
                                    ->addField(
                                        new Field(
                                            'text',
                                            [ 'name' => 'position' ],
                                            [ 'label' => 'pages.participants.position' ]
                                        )
                                    )
                                    ->addField(
                                        new Field(
                                            'image',
                                            [ 'name' => 'image' ],
                                            [ 'label' => 'pages.participants.image' ]
                                        )
                                    )
                                    ->addField(
                                        new Field(
                                            'richtext',
                                            [ 'name' => 'description' ],
                                            [ 'label' => 'pages.participants.description' ]
                                        )
                                    )
                                    ->setLayout([
                                        [ 'name', 'position', 'image' ],
                                        [ 'description' ]
                                    ])
                            ]
                        )
                    )
                    ->addField(
                        new Field(
                            'richtext',
                            [ 'name' => 'agenda_intro' ],
                            [ 'label' => 'pages.agendaintro' ]
                        )
                    )
                    ->addField(
                        new Field(
                            'json',
                            [ 'name' => 'agenda' ],
                            [
                                'label' => 'pages.agenda',
                                'form'  => (new Form())
                                    ->addField(
                                        new Field(
                                            'text',
                                            [ 'name' => 'time' ],
                                            [ 'label' => 'pages.agenda.time' ]
                                        )
                                    )
                                    ->addField(
                                        new Field(
                                            'text',
                                            [ 'name' => 'title' ],
                                            [ 'label' => 'pages.agenda.title' ]
                                        )
                                    )
                                    ->addField(
                                        new Field(
                                            'richtext',
                                            [ 'name' => 'description' ],
                                            [ 'label' => 'pages.agenda.description' ]
                                        )
                                    )
                                    ->setLayout([
                                        [ 'time', 'title' ],
                                        [ 'description' ]
                                    ])
                            ]
                        )
                    )
                    ->addField(
                        new Field(
                            'text',
                            [ 'name' => 'generalinfo_title' ],
                            [ 'label' => 'pages.generalinfo.title' ]
                        )
                    )
                    ->addField(
                        new Field(
                            'richtext',
                            [ 'name' => 'generalinfo_description' ],
                            [ 'label' => 'pages.generalinfo_description.description' ]
                        )
                    );
                break;
            default:
                $form = new Form();
                break;
        }
        return $form->populate($data);
    }
    /**
     * @param string $name
     * @param array<string,mixed> $data
     * @return Form
     */
    /** @SuppressWarnings(PHPMD.UnusedFormalParameter) */
    public function widget(string $name, array $data, array $context = []): Form
    {
        switch ($name) {
            case 'richtext':
                return (new Form())
                    ->addField(
                        new Field('richtext', ['name' => 'richtext'], ['label' => ''])
                    )
                    ->populate($data);
            case 'text':
                return (new Form())
                    ->addField(
                        new Field('textarea', ['name' => 'textarea'], ['label' => ''])
                    )
                    ->populate($data);
            default:
                return new Form();
        }
    }

    public static function templates(): array
    {
        return [
            'page'      => [],
            'pageforum' => [],
            'homepage'  => [
                'news-tabs',
                'video-section',
                'money'
            ],
            'search'    => [],
            'sitemap'   => []
        ];
    }
    public static function widgets(): array
    {
        return [ 'richtext', 'text' ];
    }
}
