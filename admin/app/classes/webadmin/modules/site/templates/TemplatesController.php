<?php

declare(strict_types=1);

namespace webadmin\modules\site\templates;

use vakata\http\Request as Request;
use vakata\http\Response as Response;
use League\Plates\Engine as Views;
use vakata\html\HTML;
use vakata\html\Form;
use vakata\html\Table;
use vakata\html\TableRow;
use webadmin\modules\site\crud\CRUDController;
use webadmin\modules\site\pages\PagesController;
use vakata\collection\Collection;
use vakata\database\schema\Entity;
use vakata\intl\Intl;

class TemplatesController extends CRUDController
{
    private PagesController $pages;
    private TemplatesService $service;
    private Intl $intl;

    public function __construct(
        Request $request,
        Response $response,
        Views $views,
        TemplatesService $service,
        PagesController $pages,
        Intl $intl
    ) {
        if (!$views->getFolders()->exists('templates')) {
            $views->addFolder('templates', __DIR__ . '/views');
        }
        $this->intl = $intl;
        $this->pages = $pages;
        $this->service = $service;
        parent::__construct($request, $response, $views, $service);
    }
    /**
     * @param iterable<\vakata\database\schema\Entity> $entities
     * @return Table
     */
    protected function getTable(iterable $entities): Table
    {
        $table = parent::getTable($entities);
        $table
            ->removeColumn('template')
            ->removeColumn('widgets')
            ->removeColumn('zones')
            ->removeColumn('child_default')
            ->getColumn('is_default')
                ->setMap(function (mixed $v): HTML {
                    return new HTML(
                        (int)$v ? '<i class="ui check icon"></i>' : ''
                    );
                });
        Collection::from($table->getRows())->each(function (TableRow $v) {
            $v->removeOperation('read');
            $v->removeOperation('delete');
        });
        return $table;
    }

    protected function getForm(): Form
    {
        $form = parent::getForm();
        $templates = array_keys($this->pages->getTemplates());
        $form->removeField('template');
        $form->getField('is_default')->setType('checkbox');
        $form->getField('zones')
            ->setAttr('data-serialize', 'zones')
            ->setType('checkboxes')
            ->setOption('values', ['main' => 'main']);
        $form->getField('widgets')
            ->setType('custom')
            ->setOption('view', 'templates::widgets')
            ->setOption('form', '')
            ->setOption('widgets', $this->pages->getWidgets());
        $form->getField('base')
            ->setType('select')
            ->setAttr('data-redraw', '1')
            ->setOption('values', array_combine($templates, $templates));
        $form->getField('child_default')
            ->setType('select')
            ->setOption('values', ['' => '-- без --'] + $this->service->templates());
        return $form;
    }
    protected function getCreateForm(array $data = []): Form
    {
        $ret = parent::getCreateForm($data);
        $templates = $this->pages->getTemplates();
        $zones = $templates[$data['base'] ?? array_keys($templates)[0]] ?? [];
        $zones[] = 'main';
        $zones = array_unique($zones);
        if (isset($data['zones']) && is_string($data['zones'])) {
            $data['zones'] = json_decode($data['zones'], true);
        }
        if (!isset($data['zones'])) {
            $data['zones'] = [];
        }
        $ret->getField('zones')
            ->setOption('values', array_combine($zones, $zones))
            ->setValue($data['zones']['zones'] ?? []);
        $forms = $this->widgetForms([], $zones);

        $ret->getField('widgets')->setOption(
            'form',
            implode(
                '',
                array_map(
                    function ($v, $k) {
                        return '<div data-serialize="' . $k . '" ' .
                            ($k === 'widget_main' ? 'class="widget_main"' : '') . '>' . $v . '</div>';
                    },
                    $forms,
                    array_keys($forms)
                )
            )
        );
        return $ret;
    }
    protected function getUpdateForm(?Entity $entity = null, array $data = []): Form
    {
        $ret = parent::getUpdateForm($entity, $data);
        $templates = $this->pages->getTemplates();
        $zones = $templates[$data['base'] ?? $entity?->base ?? array_keys($templates)[0]] ?? [];
        $zones[] = 'main';
        $zones = array_unique($zones);
        if (isset($data['zones']) && is_string($data['zones'])) {
            $data['zones'] = json_decode($data['zones'], true);
        }
        if (!isset($data['zones'])) {
            $data['zones'] = [];
        }
        $ret->getField('zones')
            ->setOption('values', array_combine($zones, $zones))
            ->setValue($data['zones']['zones'] ?? $entity?->zones ?? []);
        $forms = $this->widgetForms(json_decode($entity?->widgets ?? '[]', true) ?? [], $zones);

        $ret->getField('widgets')->setOption(
            'form',
            implode(
                '',
                array_map(
                    function ($v, $k) {
                        return '<div data-serialize="' . $k . '" ' .
                            ($k === 'widget_main' ? 'class="widget_main"' : '') . '>' . $v . '</div>';
                    },
                    $forms,
                    array_keys($forms)
                )
            )
        );
        return $ret;
    }

    public function postRedraw(): Response
    {
        $data = [];
        $post = $this->request->getPost();
        foreach ($post as $k => $v) {
            $post[$k] = $v && $v[0] === '{' ? (json_decode($v, true) ?? []) : $v;
        }
        $zones = $this->pages->getTemplates()[$post['base']] ?? [];
        $zones[] = 'main';
        $zones = array_unique($zones);
        $entity = null;
        if ($this->url->getSegment(2)) {
            $entity = $this->service->read($this->url->getSegment(2));
        }
        $widgets = json_decode($entity?->widgets ?? '[]', true) ?? [];
        $newWidgets = [];
        $widgetForms = $this->pages->getWidgets();
        foreach ($post as $k => $v) {
            foreach ($widgetForms as $vv) {
                /** @psalm-suppress RedundantCast */
                if (strpos((string)$k, $vv) === 0) {
                    $newWidgets[$k] = $v;
                }
            }
        }
        $data = $this->widgetForms(array_merge($widgets, $newWidgets, ['widget_main' => $post['widget_main']]), $zones);
        $form = (int)$this->url->getSegment(2) ?
            $this->getUpdateForm($this->service->read($this->url->getSegment(2)), $this->request->getPost()) :
            $this->getCreateForm($this->request->getPost());
        $data['zones'] = $this->views->render('webadmin::field/checkboxes', [ 'field' => $form->getField('zones') ]);
        $data['zones'] = preg_replace('(</div>$)', '', explode('data-serialize="zones">', $data['zones'])[1]);
        return $this->response
            ->setContentTypeByExtension('json')
            ->setBody(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
    }
    /**
     * @param array<string,mixed> $widgets
     * @return array<int|string,string>
     */
    protected function widgetForms(array $widgets, array $zones): array
    {
        $forms = $this->pages->widgetsForms($widgets);
        return array_combine(
            array_keys($forms),
            array_map(
                function ($v, $k) use ($zones) {
                    $k = (string)$k;
                    $hidden = (int)$v->getField('__hidden')->getValue();
                    $zone = ($v->getField('__zone')->getValue() ?? 'main') ?: 'main';
                    $dropdown = '<div ' .
                        'class="ui widget-zone teal icon compact mini right floated pointing dropdown button">' .
                        '<i class="th icon"></i>' .
                        '<div class="menu">';
                    foreach ($zones as $z) {
                        $dropdown .= '<div class="' . ($z === $zone ? 'selected' : '') . ' item">' . $z . '</div>';
                    }
                    $dropdown .= '</div></div>';
                    return '' .
                        '<button class="ui widget-remove red icon compact mini right floated button">' .
                        '<i class="close icon"></i>' .
                        '</button>' .
                        '<button class="ui widget-toggle ' .
                            ($hidden ? 'orange' : 'teal') . ' icon compact mini right floated button">' .
                        '<i class="' . ($hidden ? 'eye slash' : 'eye') . ' icon"></i>' .
                        '</button>' .
                        $dropdown .
                        '<button class="ui widget-down teal icon compact mini right floated button">' .
                        '<i class="chevron down icon"></i>' .
                        '</button>' .
                        '<button class="ui widget-up teal icon compact mini right floated button">' .
                        '<i class="chevron up icon"></i>' .
                        '</button>' .
                        '<span class="widget-title">' .
                            $this->intl->get(preg_replace('(__\d+$)', '', $k) ?? '') .
                        '</span>' .
                        $this->views->render('webadmin::form', ['form' => $v]);
                },
                $forms,
                array_keys($forms)
            )
        );
    }
}
