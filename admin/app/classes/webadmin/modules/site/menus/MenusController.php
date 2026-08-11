<?php

declare(strict_types=1);

namespace webadmin\modules\site\menus;

use vakata\html\Field;
use vakata\html\Form;
use vakata\html\HTML;
use vakata\html\Table;
use vakata\html\TableRow;
use webadmin\modules\site\crud\CRUDController;
use vakata\http\Request;
use vakata\http\Response;
use League\Plates\Engine as Views;
use vakata\database\schema\Entity;

class MenusController extends CRUDController
{
    private MenusService $service;

    public function __construct(Request $request, Response $response, Views $views, MenusService $service)
    {
        $this->service = $service;
        parent::__construct($request, $response, $views, $service);
    }
    /**
     * @param iterable<\vakata\database\schema\Entity> $entities
     * @return Table
     */
    protected function getTable(iterable $entities): Table
    {
        $langs = $this->service->getLanguages();
        $ret = parent::getTable($entities);
        $ret
            ->removeColumn('menu')
            ->removeColumn('site')
            ->removeColumn('items')
            ->getColumn('is_default')
                ->setMap(function (mixed $v): HTML {
                    return new HTML(
                        (int)$v ? '<i class="ui check icon"></i>' : ''
                    );
                });
        $ret->getColumn('lang')
                ->setMap(function (mixed $v) use ($langs) {
                    return $langs[$v] ?? '';
                });
        return $ret;
    }
    protected function getRow(Entity $entity, mixed $id): TableRow
    {
        $row = parent::getRow($entity, $id);
        $row->removeOperation('read');
        return $row;
    }
    protected function getForm(): Form
    {
        $items = $this->service->items();
        $form = parent::getForm();
        $form
            ->removeField('menu')
            ->getField('is_default')
                ->setType('checkbox');
        $form
            ->getField('lang')
                ->setType('select')->setOption('values', $this->service->getLanguages())->setAttr('data-redraw', '1');
        $form
            ->getField('items')
                ->setType('json')
                ->setOption(
                    'form',
                    (new Form())
                        ->addField(
                            new Field('select', ['name' => 'type'], [ 'values' => $items, 'label' => 'menus.items'])
                        )
                        ->addField(new Field('text', ['name' => 'name'], [ 'label' => 'menus.text' ]))
                        ->addField(new Field('text', ['name' => 'href'], [ 'label' => 'menus.link' ]))
                        ->addField(new Field('text', ['name' => 'depth'], [ 'label' => 'menus.depth' ]))
                )
                ->setOption('min', 1);
        return $form;
    }
    protected function getCreateForm(array $data = []): Form
    {
        $form = parent::getCreateForm($data);
        if (isset($data['lang']) && (int)$data['lang']) {
            $form->getField('items')->getOption('form')->getField('type')
                ->setOption('values', $this->service->items((int)$data['lang']));
        }
        return $form;
    }
    protected function getUpdateForm(?Entity $entity = null, array $data = []): Form
    {
        $lang = $entity?->lang ?? 1;
        if (isset($data['lang']) && (int)$data['lang']) {
            $lang = (int)$data['lang'];
        }
        $form = parent::getUpdateForm($entity, $data);
        $form->getField('items')->getOption('form')->getField('type')
                ->setOption('values', $this->service->items($lang));
        return $form;
    }
}
