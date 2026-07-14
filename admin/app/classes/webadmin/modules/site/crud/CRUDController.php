<?php

declare(strict_types=1);

namespace webadmin\modules\site\crud;

use vakata\html\Form;
use vakata\html\TableRow;
use League\Plates\Engine as Views;
use webadmin\modules\common\crud\CRUDController as CoreCRUDController;
use webadmin\modules\common\crud\CRUDServiceInterface;
use vakata\database\schema\Entity;
use vakata\http\Request;
use vakata\http\Response;

abstract class CRUDController extends CoreCRUDController
{
    private CRUDServiceInterface $service;

    public function __construct(Request $request, Response $response, Views $views, CRUDServiceInterface $service)
    {
        parent::__construct($request, $response, $views, $service);
        $this->service = $service;
    }

    protected function getRow(Entity $entity, mixed $id): TableRow
    {
        $row = parent::getRow($entity, $id);
        if ($this->service instanceof CRUDService && !$this->service->canUpdate($entity)) {
            $row->removeOperation('update');
        }
        return $row;
    }
    protected function getForm(): Form
    {
        $form = parent::getForm();
        if ($form->hasField('_status')) {
            $form->getField('_status')
                ->setType('select')
                ->setOptions(
                    [
                        'label' => $this->module . '.columns._status',
                        'values' => $this->service instanceof CRUDService && $this->service->canPublish() ?
                            [
                                'draft' => 'draft',
                                'pending' => 'pending',
                                'published' => 'published',
                                'rejected' => 'rejected'
                            ] :
                            [
                                'draft' => 'draft',
                                'pending' => 'pending'
                            ]
                    ]
                );
        }
        foreach (['usr', 'grp', '_created', '_updated', 'org', 'site'] as $name) {
            if ($form->hasField($name)) {
                $form->removeField($name);
            }
        }
        return $form;
    }
}
