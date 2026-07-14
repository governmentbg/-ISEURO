<?php

declare(strict_types=1);

namespace webadmin\modules\site\sites;

use vakata\collection\Collection;
use vakata\html\Field as Field;
use vakata\html\Form;
use vakata\html\Table;
use vakata\html\TableRow;
use vakata\http\Request as Request;
use vakata\http\Response as Response;
use League\Plates\Engine as Views;
use webadmin\modules\common\crud\CRUDController;
use vakata\database\schema\Entity;

class SitesController extends CRUDController
{
    private SitesService $service;

    public function __construct(Request $request, Response $response, Views $views, SitesService $service)
    {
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
        $table
            ->removeColumn('site')
            ->removeColumn('domains')
            ->removeColumn('disabled')
            ->removeColumn('dflt')
            ->removeColumn('tree');
        Collection::from($table->getRows())->each(function (TableRow $v) {
            $operations = $v->getOperations();
            $operations = [
                'update' => $operations['update']
            ];
            $v->setOperations($operations);
        });
        return $table;
    }

    protected function getForm(): Form
    {
        $form = parent::getForm();
        $form
            ->removeField('site');
        $langs = $this->service->getAvailableLangs();
        $form->addField(
            new Field(
                'checkboxes',
                [ 'name' => 'langs' ],
                [ 'label' => $this->module . '.columns.langs', 'grid' => 4, 'values' => $langs ]
            )
        );
        $tree = $this->service->tree();
        $form->getField("domains")->setType("textarea");
        $form->getField("disabled")->setType("checkbox");
        $form->getField("dflt")->setType("checkbox");
        $form->getField("tree")->setType("tree")->setOptions([
            'label' => $this->module . '.columns.tree',
            'values' => $tree,
            'multiple' => false
        ]);
        return $form;
    }
    protected function getRow(Entity $entity, mixed $id): TableRow
    {
        $row = parent::getRow($entity, $id);
        if ($entity->disabled) {
            $row->addClass("negative");
        }
        if (!$entity->disabled && $entity->dflt) {
            $row->addClass("positive");
        }
        return $row;
    }
    public function getDelete(): Response
    {
        throw new \Exception('Not implemented', 404);
    }
    public function postDelete(): Response
    {
        throw new \Exception('Not implemented', 404);
    }
}
