<?php

declare(strict_types=1);

namespace webadmin\modules\administration\collections;

use vakata\html\Field;
use vakata\html\Form;
use vakata\html\Table;
use vakata\html\TableRow;
use webadmin\modules\common\crud\CRUDController;
use vakata\http\Request;
use vakata\http\Response;
use League\Plates\Engine as Views;
use vakata\database\schema\Entity;

class CollectionsController extends CRUDController
{
    /**
     * @return array<string>
     */
    public static function permissions(): array
    {
        return [ 'collections/master' ];
    }

    private CollectionsService $service;

    public function __construct(Request $request, Response $response, Views $views, CollectionsService $service)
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
            ->removeColumn('collection')
            ->removeColumn('owner');
        $table
            ->getColumn('rw')
            ->setFilter(
                (new Form())
                    ->addField(
                        new Field(
                            'select',
                            ['name' => 'rw'],
                            ['values' => ['rw.no', 'rw.r', 'rw.rw'], 'translate' => true]
                        )
                    )
            )
            ->setMap(function (string|int $v) {
                return $v == 0 ? '-- без --' : ($v == 1 ? 'само преглед' : 'пълен');
            });
        return $table;
    }
    protected function getRow(Entity $entity, mixed $id): TableRow
    {
        $row = parent::getRow($entity, $id);
        $row->getOperation('read')?->hide();
        return $row;
    }
    protected function getForm(): Form
    {
        $form = parent::getForm();
        $form
            ->removeField('collection')
            ->removeField('owner');
        $form
            ->getField('rw')
                ->setType('select')
                ->setOption('translate', true)
                ->setOption('values', ['rw.no', 'rw.r', 'rw.rw']);
        $form
            ->addField(
                new Field(
                    'checkboxes',
                    ['name' => 'r'],
                    ['label' => 'collections.fields.r', 'values' => $this->service->groups(), 'grid' => 5 ]
                )
            );
        $form
        ->addField(
            new Field(
                'checkboxes',
                ['name' => 'w'],
                ['label' => 'collections.fields.w', 'values' => $this->service->groups(), 'grid' => 5 ]
            )
        );
        return $form;
    }
}
